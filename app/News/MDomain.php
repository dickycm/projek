<?php

namespace App\News;

use Illuminate\Database\Eloquent\Model;

class MDomain extends Model
{
    protected $connection = 'pgsql_news';
    protected $table = 'm_domain';
    protected $guarded = [];
}
