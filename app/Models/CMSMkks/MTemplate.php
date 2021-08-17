<?php

namespace App\Models\CMSMkks;

use Illuminate\Database\Eloquent\Model;

class MTemplate extends Model
{
    protected $connection = 'pgsql_cms';
    protected $table = 'm_template';
    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];
}
