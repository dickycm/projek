<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class Galery extends Model
{
    public $table = 'konten_galeri_album';
    const CREATED_AT = 'dibuat_tgl';
    const UPDATED_AT = 'diubah_tgl';
    
    protected $fillable = [
        'id',
        'judul',
        'deskripsi',
        'moderator',
        'slug',
        'status_konten',
        'jadwal_tayang',
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

    protected function serializeDate(DateTimeInterface $date) {
        return $date->format('Y-m-d H:i:s');
    }

    public function galery_detail()
    {
        return $this->hasMany('App\Models\Content\GaleryDetail', 'konten_galeri_album_id');
    }
}
