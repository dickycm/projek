<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class Prestasi extends Model
{
    // use SoftDeletes;

    public $table = 'prestasi';

    protected $dates = [
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

    protected $fillable = [
        'domain_id',
        'nama_kejuaraan',
        'peringkat_kejuaraan',
        'tingkat_kejuaraan',
        'tahun_kejuaraan',
        'deskripsi',
        'tayang',
        'moderator',
        'slug',
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

    public function log_konten()
    {
        return $this->hasOne('App\Models\Report\LogKonten', 'konten_id');
    }

    public function log_komentar()
    {
        return $this->hasOne('App\Models\Report\LogKomentar', 'konten_id');
    }

    public function log_viewer()
    {
        return $this->hasOne('App\Models\Report\LogViewer', 'konten_id');
    }

    public function log_like_dislike()
    {
        return $this->hasOne('App\Models\Report\LogLikeDislike', 'konten_id');
    }

    public function m_domain()
    {
        return $this->belongsTo('App\Models\Report\MDomain', 'domain_id', 'id');
    }
}
