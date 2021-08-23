<?php

namespace App\Models\CMSMkks;

use Illuminate\Database\Eloquent\Model;

class MTanggalUser extends Model
{
    protected $connection = 'pgsql_cms';
    protected $table = 'm_tanggal_user';
    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];
}
