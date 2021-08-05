<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;

class KontenBlas extends Model
{
   
    protected $table = 'konten_blast';
    protected $guarded = [];

    CONST CREATED_AT = 'dibuat_tgl';
    CONST UPDATED_AT = 'diubah_tgl';

    
}
