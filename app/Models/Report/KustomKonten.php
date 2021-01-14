<?php

namespace App\Models\Report;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class KustomKonten extends Model
{
    // use SoftDeletes;

    public $table = 'kustom_konten';

    protected $dates = [
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

    protected $fillable = [
        'menu_id',
        'domain_id',
        'judul',
        'deskripsi',
        'tayang',
        'moderator',
        'slug',
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

    public function menu()
    {
        return $this->belongsTo('App\Models\Report\Menu', 'menu_id', 'id');
    }

    public function m_domain()
    {
        return $this->belongsTo('App\Models\Report\MDomain', 'domain_id', 'id');
    }

    public function m_user()
    {
        return $this->belongsTo('App\Models\Report\MUser', 'dibuat_oleh', 'id');
    }

    public function log_konten()
    {
        return $this->hasMany('App\Models\Report\LogKonten', 'id');
    }

    public function log_komentar()
    {
        return $this->hasMany('App\Models\Report\LogKomentar', 'id');
    }

    public function log_viewer()
    {
        return $this->hasMany('App\Models\Report\LogViewer', 'id');
    }

    public function log_like_dislike()
    {
        return $this->hasMany('App\Models\Report\LogLikeDislike', 'id');
    }
}
