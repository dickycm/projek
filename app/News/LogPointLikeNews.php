<?php

namespace App\News;

use Illuminate\Database\Eloquent\Model;

class LogPointLikeNews extends Model
{
    protected $connection = 'pgsql_news';
    protected $table = 'log_point_like_news';
    protected $guarded = [];
}
