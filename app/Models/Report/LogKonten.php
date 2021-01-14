<?php

namespace App\Models\Report;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class LogKonten extends Model
{
    // use SoftDeletes;

    public $table = 'log_konten';

    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];

    protected $fillable = [
        'domain_id',
        'menu_id',
        'konten_id',
        'user_id',
        'dibuat_tgl',
        'diubah_tgl',
    ];

    public function m_domain()
    {
        return $this->belongsTo('App\Models\Report\MDomain', 'domain_id', 'id');
    }

    public function kustom_konten()
    {
        return $this->belongsTo('App\Models\Report\KustomKonten', 'konten_id', 'id');
    }
}
