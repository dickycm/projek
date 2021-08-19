<?php

namespace App\Models\CMSMkks;

use Illuminate\Database\Eloquent\Model;

class AnggotaSekolah extends Model
{
    protected $connection = 'pgsql_cms';
    protected $table = 'anggota_sekolah';
    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];
}
