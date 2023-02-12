<?php

namespace App\News;

use Illuminate\Database\Eloquent\Model;

class LogPointNews extends Model
{
    protected $connection = 'pgsql_news';
    protected $table = 'log_point_news';
    protected $guarded = [];
}
