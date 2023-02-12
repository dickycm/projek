<?php

namespace App\Models\CMSMkks;

use Illuminate\Database\Eloquent\Model;

class SlideAlbum extends Model
{
    protected $connection = 'pgsql_cms';
    protected $table = 'slide_album';
    protected $dates = [
        'dibuat_tgl',
        'diubah_tgl',
    ];
}
