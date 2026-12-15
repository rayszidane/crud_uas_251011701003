<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekamMedis extends Model
{
    protected $table = 'rekam_medis';

    protected $fillable = [
        'id_pasien',
        'gambar',
        'nama_pasien',
        'diagnosa',
        'dokter',
        'tanggal_kunjungan',
    ];
}