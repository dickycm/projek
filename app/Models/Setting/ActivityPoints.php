<?php

namespace App\Models\Setting;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ActivityPoints extends Model
{
    use SoftDeletes;

    public $table = 'activity_points';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'type',
        'unit',
        'point',
        'information',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
