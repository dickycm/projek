<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Tag extends Model
{

    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($data) {
            $data->created_user_id = Auth::user()->id;
        });
        static::updating(function ($data) {
            $data->created_user_id = Auth::user()->id;
        });
    }
}
