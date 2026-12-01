<?php

namespace App\Http\Controllers;


use App\Http\Controllers\Controller;
use App\Repositories\DatWajibPajakRepository;
use Exception;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;
use Throwable;

class VerifikasiWhatsAppController extends Controller
{
     /**
      * Create a new controller instance.
      */
     public function __construct(
          protected DatWajibPajakRepository $repository
     ) {}

     public function verifyWaView(Request $request)
     {
          $validator = Validator::make($request->query(), [
               'id'    => ['required', 'integer', 'digits:11', 'min:10000000000', 'max:99999999999'],
               'token' => ['required', 'string', 'alpha_num', 'size:40'],
          ]);

          if ($validator->fails()) {
               return view('verifikasi-wa-status', [
                    'success' => false,
                    'message' => 'Parameter verifikasi tidak valid atau tidak lengkap.',
               ]);
          }

          $validated = $validator->validated();

          try {
               $wp = $this->repository->verifyWaToken((int) $validated['id'], $validated['token']);

               return view('verifikasi-wa-status', [
                    'success' => true,
                    'message' => 'Nomor WhatsApp Anda berhasil diverifikasi!',
                    'nama'    => $wp->nama,
               ]);
          } catch (Throwable $e) {
               return view('verifikasi-wa-status', [
                    'success' => false,
                    'message' => 'Link verifikasi tidak valid atau sudah kedaluwarsa.',
               ]);
          }
     }
}
