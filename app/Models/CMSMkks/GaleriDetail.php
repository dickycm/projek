<?php

namespace App\Models\CMSMkks;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class GaleriDetail extends Model
{
    protected $connection = 'pgsql_cms';
    protected $table = 'galeri_detail';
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
}
