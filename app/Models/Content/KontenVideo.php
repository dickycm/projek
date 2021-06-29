<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use DateTimeInterface;

class KontenVideo extends Model
{
    protected $table = 'konten_video';
    protected $guarded = [];

    CONST CREATED_AT = 'dibuat_tgl';
    CONST UPDATED_AT = 'diubah_tgl';

    use Sluggable;

	public function sluggable()
	{
		return [
			'slug' => [
				'source' => 'judul'
			]
		];
	}

	//Mengubah Format Tanggal
	protected function serializeDate(DateTimeInterface $date) {
		return $date->format('d-M-Y H:i:s');
    }

	// User
    public function dibuat_oleh() {
        return $this->belongsTo('App\Models\Report\MUser', 'dibuat_oleh', 'id');
    }
    public function diubah_oleh() {
        return $this->belongsTo('App\Models\Report\MUser', 'diubah_oleh', 'id');
    }

}
