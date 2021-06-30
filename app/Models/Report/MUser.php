<?php

namespace App\Models\Report;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class MUser extends Model
{
    // use SoftDeletes;

    public $table = 'm_user';

    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];

    protected $fillable = [
        'domain_id',
        'uuid',
        'npsn',
        'nama',
        'username',
        'email',
        'group_code',
        'dibuat_tgl',
        'diubah_tgl',
    ];

    // one to many or many to one
    public function m_domain()
    {
        return $this->belongsTo('App\Models\Report\MDomain', 'domain_id', 'id');
    }

    public function log_konten()
    {
        return $this->hasMany('App\Models\Report\LogKonten', 'user_id');
    }

    public function log_komentar()
    {
        return $this->hasMany('App\Models\Report\LogKomentar', 'dibuat_oleh');
    }

    public function log_viewer()
    {
        return $this->hasMany('App\Models\Report\LogViewer', 'user_viewer');
    }

    public function log_like_dislike()
    {
        return $this->hasMany('App\Models\Report\LogLikeDislike', 'dibuat_oleh');
    }
    // User
    public function galeri_detail_dibuat() {
        return $this->hasMany('App\Models\Content\Galery', 'dibuat_oleh');
    }
    public function galeri_detail_diubah() {
        return $this->hasMany('App\Models\Report\Galery', 'diubah_oleh');
    }
}
