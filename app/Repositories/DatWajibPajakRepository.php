<?php

namespace App\Repositories;

use App\Models\DatWajibPajak;
use Exception;
use Illuminate\Support\Facades\DB;

class DatWajibPajakRepository
{
    public function verifyWaToken(int $id, string $token): DatWajibPajak
    {
        if ($id < 10000000000 || $id > 99999999999 || strlen($token) !== 40 || !ctype_alnum($token)) {
            throw new Exception('Link verifikasi tidak valid.');
        }

        $hashedToken = hash('sha256', $token);

        return DB::transaction(function () use ($id, $hashedToken) {
            $wp = DatWajibPajak::where('id', $id)
                ->whereNotNull('verification_token')
                ->lockForUpdate()
                ->first();

            if (!$wp || !hash_equals((string) $wp->verification_token, $hashedToken)) {
                throw new Exception('Link verifikasi tidak valid.');
            }

            $wp->timestamps = false;
            $wp->forceFill([
                'telp_verif_at'      => now(),
                'verification_token' => null,
            ])->save();

            return $wp;
        });
    }
}
