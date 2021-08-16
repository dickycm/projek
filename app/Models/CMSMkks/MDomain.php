<?php

namespace App\Models\CMSMkks;

use Illuminate\Database\Eloquent\Model;

class MDomain extends Model
{
    protected $connection = 'pgsql_cms';
    protected $table = 'm_domain';
    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];
}
