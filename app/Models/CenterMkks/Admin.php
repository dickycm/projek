<?php

namespace App\Models\CenterMkks;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $connection = 'pgsql_mkks';
    protected $table = 'admins';
}
