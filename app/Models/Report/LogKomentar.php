<?php

namespace App\Models\Report;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class LogKomentar extends Model
{
    // use SoftDeletes;

    public $table = 'log_komentar';

    protected $dates = [
        'disetujui_oleh',
        'disetujui_tgl',
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

    protected $fillable = [
        'menu_id',
        'konten_id',
        'domain_id',
        'deskripsi',
        'tayang',
        'disetujui_oleh',
        'disetujui_tgl',
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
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
