<?php

namespace App\Models\Mkks;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $connection = 'pgsql_mkks';
    protected $table = 'berita';
}
