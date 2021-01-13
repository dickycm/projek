<?php

namespace App\Models\UserManagement;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApplicationTypes extends Model
{
    use SoftDeletes;

    public $table = 'application_types';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'name',
        'information',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function detail_users()
    {
        return $this->hasMany('App\Models\UserManagement\DetailUsers', 'application_types_id');
    }
}
