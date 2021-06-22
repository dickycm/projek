<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;

class GaleryDetail extends Model
{
    public $table = 'konten_galeri_detail';

    const CREATED_AT = 'dibuat_tgl';
    const UPDATED_AT = 'diubah_tgl';

    protected $fillable = [
        'id',
        'galeri_album_id',
        'judul',
        'gambar',
        'deskripsi',
        'cover',
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

    public function galeri_album() {
        return $this->belongsTo('App\Models\Content\Galery', 'id');
    }



}
