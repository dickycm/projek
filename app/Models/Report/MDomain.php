<?php

namespace App\Models\Report;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class MDomain extends Model
{
    // use SoftDeletes;

    public $table = 'm_domain';

    protected $dates = [
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

    protected $fillable = [
        'm_paket_id',
        'domain',
        'npsn',
        'jenjang',
        'jenis_institusi',
        'logo',
        'tagline',
        'telepon',
        'alamat',
        'latitude',
        'longtitude',
        'client_id',
        'client_secret',
        'jumlah_database',
        'jumlah_email',
        'jumlah_subdomain',
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

    // one to many or many to one
    public function log_komentar()
    {
        return $this->hasMany('App\Models\Report\LogKomentar', 'domain_id');
    }

    public function log_konten()
    {
        return $this->hasMany('App\Models\Report\LogKonten', 'domain_id');
    }

    public function log_like_dislike()
    {
        return $this->hasMany('App\Models\Report\LogLikeDislike', 'domain_id');
    }

    public function log_viewer()
    {
        return $this->hasMany('App\Models\Report\LogViewer', 'domain_id');
    }

    // for result point
    public function log_points()
    {
        return $this->hasMany('App\Models\Report\LogPoints', 'domain_id');
    }

    public function log_point_views()
    {
        return $this->hasMany('App\Models\Report\LogPointViews', 'domain_id');
    }

    public function log_point_comments()
    {
        return $this->hasMany('App\Models\Report\LogPointComments', 'domain_id');
    }

    public function log_point_likes()
    {
        return $this->hasMany('App\Models\Report\LogPointLikes', 'domain_id');
    }

    public function log_point_dislikes()
    {
        return $this->hasMany('App\Models\Report\LogPointDislikes', 'domain_id');
    }


    public function m_user()
    {
        return $this->hasMany('App\Models\Report\MUser', 'domain_id');
    }

    public function kustom_konten()
    {
        return $this->hasMany('App\Models\Report\KustomKonten', 'domain_id');
    }

    public function menu()
    {
        return $this->hasMany('App\Models\Report\Menu', 'domain_id');
    }
}
