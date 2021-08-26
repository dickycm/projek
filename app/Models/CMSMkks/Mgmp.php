<?php

namespace App\Models\CMSMkks;

use Illuminate\Database\Eloquent\Model;

class Mgmp extends Model
{
    protected $connection = 'pgsql_cms';
    protected $table = 'mgmp';

    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];
}
