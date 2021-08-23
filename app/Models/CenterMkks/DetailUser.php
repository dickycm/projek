<?php

namespace App\Models\CenterMkks;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetailUser extends Model
{
    use SoftDeletes;

    protected $connection = 'pgsql_mkks';
    public $table = 'detail_users';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'users_id',
        'application_types_id',
        'photo',
        'mobile_phone',
        'information',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    // one to one
    public function user()
    {
        return $this->belongsTo('App\User', 'users_id', 'id');
    }

    // one to many or many to one
    public function application_types()
    {
        return $this->belongsTo('App\Models\UserManagement\ApplicationTypes', 'application_types_id', 'id');
    }

    public function getPhotoAttribute($value)
    {
        return url('storage/' . $value);
    }
}
