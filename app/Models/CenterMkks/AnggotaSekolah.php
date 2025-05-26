<?php

namespace App\Models\CenterMkks;

use Illuminate\Database\Eloquent\Model;

class AnggotaSekolah extends Model
{
    protected $connection = 'pgsql_mkks';
    protected $table = 'anggota_sekolah';
    protected $guarded = [];

    const JABATAN = [
        0 => 'Ketua',
        1 => 'Wakil',
        2 => 'Bendahara',
    ];

    const JENIS_KELAMIN = [
        0 => 'Tidak diketahui',
        1 => 'Laki - Laki',
        2 => 'Perempuan',
    ];

    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];
}
