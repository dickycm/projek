<?php

namespace App\Models\Report;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    // use SoftDeletes;

    public $table = 'menu';

    protected $dates = [
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

    protected $fillable = [
        'sub_id',
        'domain_id',
        'nama_menu',
        'set_urutan',
        'tayang',
        'slug',
        'default',
        'jenis',
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

    public function m_domain()
    {
        return $this->belongsTo('App\Models\Report\MDomain', 'domain_id', 'id');
    }

    public function log_konten()
    {
        return $this->hasMany('App\Models\Report\LogKonten', 'menu_id');
    }

    public function log_komentar()
    {
        return $this->hasMany('App\Models\Report\LogKomentar', 'menu_id');
    }

    public function log_viewer()
    {
        return $this->hasMany('App\Models\Report\LogViewer', 'menu_id');
    }

    public function log_like_dislike()
    {
        return $this->hasMany('App\Models\Report\LogLikeDislike', 'menu_id');
    }

    public function parent()
    {
        return $this->belongsTo('\App\Models\Report\Menu', 'sub_id', 'id');
    }
}
