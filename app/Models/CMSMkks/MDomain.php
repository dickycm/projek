<?php

namespace App\Models\CMSMkks;

use Illuminate\Database\Eloquent\Model;

class MDomain extends Model
{
    protected $connection = 'pgsql_mkks';
    protected $table = 'm_domain';
    protected $guarded = [];
    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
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

    public function menu()
    {
        return $this->hasMany(\App\Models\CMSMkks\Menu::class, 'domain_id');
    }

    public function anggota_sekolah()
    {
        return $this->hasMany(\App\Models\CMSMkks\AnggotaSekolah::class, 'domain_id');
    }

    public function template() {
        return $this->hasOne(\App\Models\CMSMkks\Template::class, 'domain_id');
    }

    public function slide_album()
    {
        return $this->hasMany('App\Models\Content\SlideAlbum', 'domain_id');
    }

    public function slide_detail()
    {
        return $this->hasMany('App\Models\Content\SlideDetail', 'domain_id');
    }

    public function visi_misi()
    {
        return $this->hasMany(\App\Models\CMSMkks\VisiMisi::class, 'domain_id');
    }

    public function video()
    {
        return $this->hasMany(\App\Models\CMSMkks\Video::class, 'domain_id');
    }

    public function berita()
    {
        return $this->hasMany(\App\Models\CMSMkks\Berita::class, 'domain_id');
    }

    public function galeri_detail()
    {
        return $this->hasMany(\App\Models\CMSMkks\Video::class, 'domain_id');
    }

    public function agenda()
    {
        return $this->hasMany(\App\Models\CMSMkks\Agenda::class, 'domain_id');
    }

/*     public function kalender_pendidikan()
    {
        return $this->hasMany(\App\Models\CMSMkks\MTanggalUser::class, 'domain_id');
    } */

    public function log_viewer()
    {
        return $this->hasMany('App\Models\Report\LogViewer', 'domain_id');
    }

    public function log_komentar()
    {
        return $this->hasMany(\App\Models\CMSMkks\LogKomentar::class, 'domain_id');
    }

    public function m_user()
    {
        return $this->hasOne(\App\Models\CMSMkks\MUser::class, 'domain_id');
    }

    public function users() {
        return $this->hasMany(\App\Models\CMSMkks\MUser::class, 'domain_id');
    }

    public function organisasi()
    {
        return $this->hasMany(\App\Models\CMSMkks\Organisasi::class, 'domain_id');
    }
}
