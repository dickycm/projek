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

    public function mgmp_anggotas()
    {
        return $this->hasMany(\App\Models\CMSMkks\MgmpAnggota::class, 'mgmp_id', 'id');
    }
}
