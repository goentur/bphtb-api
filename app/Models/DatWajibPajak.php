<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;

#[Table('bphtb.dat_wajib_pajak')]
#[Fillable([
     'telp_verif_at',
     'verification_token',
     'updated_at',
])]
class DatWajibPajak extends Model
{
     protected $casts = [
          'telp_verif_at' => 'datetime:Y-m-d H:i:s',
          'updated_at' => 'datetime:Y-m-d H:i:s',
     ];
}
