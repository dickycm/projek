<?php

namespace App\Models\CenterMkks;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Video extends Model
{
    use Sluggable;

    protected $connection = 'pgsql_mkks';

    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];
    protected $table = 'video';
    protected $appends = ['deskripsi_singkat'];

    const CREATED_AT = 'dibuat_tgl';
    const UPDATED_AT = 'diubah_tgl';
    const VIDEO = 'video';
    
    const TRUE = 1;
    const FALSE = 0;
    const TYPES = [
        'approval',
        'urgent',
        'draf'
    ];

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

    public function domain()
    {
        return $this->hasOne(MDomain::class, 'id', 'domain_id');
    }

    public function blast()
    {
        return $this->hasMany(Blast::class, 'parent_id', 'id');
    }

    public function getDeskripsiSingkatAttribute()
    {
        return Str::words(strip_tags($this->attributes['deskripsi']), 10);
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
