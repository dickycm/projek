<?php

namespace App\Models\CMSMkks;

use Illuminate\Database\Eloquent\Model;

class LogKomentar extends Model
{
    protected $connection = 'pgsql_cms';
    protected $table = 'log_viewer';
    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];

    public function menu()
    {
        return $this->hasMany(\App\Models\CMSMkks\Menu::class, 'domain_id');
    }
}
