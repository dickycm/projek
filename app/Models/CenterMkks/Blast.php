<?php

namespace App\Models\CenterMkks;

use App\Models\CMSMkks\AnggotaSekolah;
use App\Models\CMSMkks\MDomain;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
// use Hoyvoy\CrossDatabase\Eloquent\Model;
class Blast extends Model
{
    protected $connection = 'pgsql_mkks';

    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];

    const CREATED_AT = 'dibuat_tgl';
    const UPDATED_AT = 'diubah_tgl';
    const BERITA = 'berita';
    const GALERI_ALBUM = 'galeri_album';
    const GALERI_DETAIL = 'galeri_detail';
    const ARTIKEL = 'artikel';
    const VISI_MISI = 'visi_misi';
    const VIDEO = 'video';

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

    public function domain()
    {
        return $this->hasOne(MDomain::class, 'id', 'domain_id');
    }

    public function anggota_sekolah()
    {
        return $this->hasOne(AnggotaSekolah::class, 'id', 'anggota_sekolah_id');
    }

    public function videoCms()
    {
        return $this->hasOne(\App\Models\CMSMkks\Video::class, 'id', 'external_id');
    }
}
