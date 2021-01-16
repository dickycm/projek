<?php

namespace App\Models\Report;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogPointDislikes extends Model
{
    use SoftDeletes;

    public $table = 'log_point_dislikes';

    protected $dates = [
        'deleted_at',
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'domain_id',
        'point',
        'last_check_date',
        'deleted_at',
        'created_at',
        'updated_at',
    ];

    // one to many or many to one
    public function m_domain()
    {
        return $this->belongsTo('App\Models\Report\MDomain', 'domain_id', 'id');
    }
}
