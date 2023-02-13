<?php

namespace App\Models\Content;

use App\Models\Report\MDomain;
use Illuminate\Database\Eloquent\Model;

class TagDetail extends Model
{
    protected $guarded = [];

    public function domain_id()
    {
        return $this->belongsTo(MDomain::class, 'm_domain_id')->withDefault();
    }
}
