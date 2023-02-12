<?php

namespace App\Models\CMSMkks;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $connection = 'pgsql_cms';
    protected $table = 'menu';
    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];
}
