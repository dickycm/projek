<?php

namespace App\News;

use Illuminate\Database\Eloquent\Model;

class LogPointDislikeNews extends Model
{
    protected $connection = 'pgsql_news';
    protected $table = 'log_point_dislike_news';
    protected $guarded = [];
}
