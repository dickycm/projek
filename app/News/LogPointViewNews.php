<?php

namespace App\News;

use Illuminate\Database\Eloquent\Model;

class LogPointViewNews extends Model
{
    protected $connection = 'pgsql_news';
    protected $table = 'log_point_view_news';
    protected $guarded = [];
}
