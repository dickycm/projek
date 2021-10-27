<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogEvent extends Model
{

	protected $connection = 'pgsql';

    protected $table = 'log_event';

   	protected $guarded = [];
}
