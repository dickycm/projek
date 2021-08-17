<?php

namespace App\Models\CMSMkks;

use Illuminate\Database\Eloquent\Model;

class LogViewer extends Model
{
    protected $connection = 'pgsql_cms';
    protected $table = 'log_viewer';
    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];
}
