<?php

namespace App\Models\Report;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class LogViewer extends Model
{
    // use SoftDeletes;

    public $table = 'log_viewer';

    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];

    protected $fillable = [
        'menu_id',
        'konten_id',
        'domain_id',
        'ip_viewer',
        'user_viewer',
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
