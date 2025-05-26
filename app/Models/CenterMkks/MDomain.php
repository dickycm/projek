<?php

namespace App\Models\CenterMkks;

use Illuminate\Database\Eloquent\Model;

class MDomain extends Model
{
    protected $connection = 'pgsql_mkks';

    protected $table = 'm_domain';
}
