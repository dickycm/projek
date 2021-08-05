<?php

namespace App\Models\Report;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $table = 'template';

    public function mTemplate()
    {
        return $this->belongsTo(MTemplate::class, 'm_template_id');
    }
}
