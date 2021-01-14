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

    public function log_points()
    {
        return $this->hasOne('App\Models\Report\LogPoints', 'm_user_id')->orderBy('point', 'desc');
    }

    public function log_point_views()
    {
        return $this->hasOne('App\Models\Report\LogPointViews', 'm_user_id')->orderBy('point', 'desc');
    }

    public function log_point_comments()
    {
        return $this->hasOne('App\Models\Report\LogComments', 'm_user_id')->orderBy('point', 'desc');
    }

    public function log_point_likes()
    {
        return $this->hasOne('App\Models\Report\LogPointLikes', 'm_user_id')->orderBy('point', 'desc');
    }

    public function log_point_dislikes()
    {
        return $this->hasOne('App\Models\Report\LogPointDislikes', 'm_user_id')->orderBy('point', 'desc');
    }

    public function kustom_konten()
    {
        return $this->hasMany('App\Models\Report\MUser', 'id');
    }
}
