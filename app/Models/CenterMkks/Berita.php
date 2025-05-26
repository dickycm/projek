<?php

namespace App\Models\CenterMkks;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use Sluggable;

    protected $connection = 'pgsql_mkks';
    protected $table = 'berita';
    protected $appends = ['deskripsi_singkat'];

    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];

    const CREATED_AT = 'dibuat_tgl';
    const UPDATED_AT = 'diubah_tgl';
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

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'judul'
            ]
        ];
    }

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

    public function getDeskripsiSingkatAttribute()
    {
        return Str::words(strip_tags($this->attributes['deskripsi']), 10);
    }

    public function blast()
    {
        return $this->hasMany(Blast::class, 'parent_id', 'id');
    }


}
