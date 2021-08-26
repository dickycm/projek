<?php

namespace App\Models\CMSMkks;

use Illuminate\Database\Eloquent\Model;

class MGMPAnggota extends Model
{
    protected $connection = 'pgsql_cms';
    protected $table = 'mgmp_anggota';

    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];
}
