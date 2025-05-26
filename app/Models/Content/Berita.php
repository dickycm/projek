<?php

namespace App\Models\Content;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class Berita extends Model
{
    // use SoftDeletes;
    use Sluggable;

    public $table = 'berita';

     protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];

    const TRUE = 1;
    const FALSE = 0;
    const TYPES = [
        'approval',
        'urgent',
        'draf'
    ];

    const STATUS = [
        'pending' => 'pending',
        'diterima' => 'approve',
        'ditolak' => 'reject'
    ];

    const CREATED_AT = 'dibuat_tgl';
    const UPDATED_AT = 'diubah_tgl';

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'judul'
            ]
        ];
    }

    protected $fillable = [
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
