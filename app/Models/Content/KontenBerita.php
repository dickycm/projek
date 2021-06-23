<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;

class KontenBerita extends Model
{
    protected $table = 'konten_berita';
    protected $guarded = [];

    CONST CREATED_AT = 'dibuat_tgl';
    CONST UPDATED_AT = 'diubah_tgl';

}
