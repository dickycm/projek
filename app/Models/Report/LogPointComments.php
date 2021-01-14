<?php

namespace App\Models\Report;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogPointComments extends Model
{
    use SoftDeletes;

    public $table = 'log_point_comments';

    protected $dates = [
        'deleted_at',
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'm_user_id',
        'point',
        'last_check_date',
        'deleted_at',
        'created_at',
        'updated_at',
    ];

    // one to many or many to one
    public function m_user()
    {
        return $this->belongsTo('App\Models\Report\MUser', 'm_user_id', 'id');
    }
}
