<?php

namespace App\News;

use Illuminate\Database\Eloquent\Model;

class LogPointCommentNews extends Model
{
    protected $connection = 'pgsql_news';
    protected $table = 'log_point_comment_news';
    protected $guarded = [];
}
