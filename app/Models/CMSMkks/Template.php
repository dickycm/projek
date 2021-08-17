<?php

namespace App\Models\CMSMkks;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $connection = 'pgsql_cms';
    protected $table = 'template';
    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];

    public function mTemplate()
    {
        return $this->belongsTo(MTemplate::class, 'm_template_id');
    }
}
