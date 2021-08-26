<?php

namespace App\Models\CMSMkks;

use Illuminate\Database\Eloquent\Model;

class Organisasi extends Model
{
    protected $connection = 'pgsql_cms';
    protected $table = 'organisasi';

    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];
}
