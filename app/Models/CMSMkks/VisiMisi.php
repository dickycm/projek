<?php

namespace App\Models\CMSMkks;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class VisiMisi extends Model
{
    use Sluggable;

    protected $connection = 'pgsql_cms';
    protected $table = 'visi_misi';
    protected $appends = ['visi_singkat', 'misi_singkat'];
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

    public function domain()
    {
        return $this->hasOne(MDomain::class, 'id', 'domain_id');
    }

    public function getVisiSingkatAttribute()
    {
        return \Str::words(strip_tags($this->attributes['visi']), 10);
    }

    public function getMisiSingkatAttribute()
    {
        return \Str::words(strip_tags($this->attributes['misi']), 10);
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'visi'
            ]
        ];
    }
}
