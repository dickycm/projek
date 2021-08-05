<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;

class KontemBlas extends Model
{
    use Sluggable;
    protected $table = 'konten_blas';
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
