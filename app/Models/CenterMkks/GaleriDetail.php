<?php

namespace App\Models\CenterMkks;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class GaleriDetail extends Model
{
    protected $connection = 'pgsql_mkks';
    protected $table = 'galeri_detail';
    protected $appends = ['deskripsi_singkat'];

    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];

    const CREATED_AT = 'dibuat_tgl';
    const UPDATED_AT = 'diubah_tgl';
    const TRUE = 1;
    const FALSE = 0;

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
        return null;
    }

    public function blast()
    {
        return $this->hasMany(Blast::class, 'parent_id', 'id');
    }
}
