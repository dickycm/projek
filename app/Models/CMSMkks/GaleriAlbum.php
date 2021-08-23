<?php

namespace App\Models\CMSMkks;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class GaleriAlbum extends Model
{
    use Sluggable;

    protected $connection = 'pgsql_cms';
    protected $table = 'galeri_album';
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

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            try {
                $model->dibuat_oleh = auth()->id();
                $model->diubah_tgl = null;
            } catch (\Exception $e) {
                abort(500, $e->getMessage());
            }
        });
        
        static::updating(function ($model) {
            try {
                $model->diubah_oleh = auth()->id();
            } catch (\Exception $e) {
                abort(500, $e->getMessage());
            }
        });
    }

    public function galeriDetail()
    {
        return $this->hasMany(GaleriDetail::class, 'galeri_album_id', 'id');
    }

    public function domain()
    {
        return $this->hasOne(MDomain::class, 'id', 'domain_id');
    }

    public function log_viewer()
    {
        return $this->hasMany(\App\Models\CMSMkks\LogViewer::class, 'konten_id');
    }

    public function log_komentar()
    {
        return $this->hasMany(\App\Models\CMSMkks\LogKomentar::class, 'konten_id');
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'judul'
            ]
        ];
    }
}
