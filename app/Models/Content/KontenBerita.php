<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
class KontenBerita extends Model
{
    use Sluggable;
    protected $table = 'konten_berita';
    protected $guarded = [];

    CONST CREATED_AT = 'dibuat_tgl';
    CONST UPDATED_AT = 'diubah_tgl';

    public function sluggable()
    {
        return [
            'slug' => [
                'source' => 'judul'
            ]
        ];
    }


}
