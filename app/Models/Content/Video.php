<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class Video extends Model
{
    // use SoftDeletes;

    public $table = 'konten_video';
    public $timestamps = false;
    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];

    protected $fillable = [
        // 'domain_id',
        'judul',
        'video',
        'deskripsi',
        'cover',
        'jadwal_tayang',
        'moderator',
        'slug',
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

}
