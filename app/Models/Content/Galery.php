<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;

class Galery extends Model
{
    public $table = 'konten_galeri_album';
    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];
    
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

    public function galery_detail()
    {
        return $this->hasMany('App\Models\Content\GaleryDetail', 'galeri_album_id');
    }
}
