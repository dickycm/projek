<?php

namespace App\Models\Content;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class Galery extends Model
{
    use Sluggable;
    public $table = 'konten_galeri_album';
    const CREATED_AT = 'dibuat_tgl';
    const UPDATED_AT = 'diubah_tgl';

    const STATUS_KONTEN = [
        '0' => 'Draft',
        '1' => 'Sending',
        '2' => 'Sent'
    ];
    
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'judul'
            ]
        ];
    }
    
    protected $fillable = [
        'id',
        'judul',
        'deskripsi',
        'moderator',
        'slug',
        'type_blast',
        'status',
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

    // User
    public function dibuat_oleh() {
        return $this->belongsTo('App\Models\Report\MUser', 'id');
    }
    public function diubah_oleh() {
        return $this->belongsTo('App\Models\Report\MUser', 'id');
    }
}
