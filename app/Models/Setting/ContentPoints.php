<?php

namespace App\Models\Setting;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContentPoints extends Model
{
    use SoftDeletes;

    public $table = 'content_points';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'point',
        'information',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
