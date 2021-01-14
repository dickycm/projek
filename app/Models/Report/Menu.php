<?php

namespace App\Models\Report;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    // use SoftDeletes;

    public $table = 'menu';

    protected $dates = [
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

    protected $fillable = [
        'sub_id',
        'domain_id',
        'nama_menu',
        'set_urutan',
        'tayang',
        'slug',
        'default',
        'jenis',
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

    public function m_domain()
    {
        return $this->belongsTo('App\Models\Report\MDomain', 'domain_id', 'id');
    }

    public function kustom_konten()
    {
        return $this->hasMany('App\Models\Report\KustomKonten', 'id');
    }
}
