<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class OsisPengurus extends Model
{
    // use SoftDeletes;

    public $table = 'osis_pengurus';

    protected $dates = [
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

    protected $fillable = [
        'domain_id',
        'nama',
        'tahun_ajaran',
        'kelas',
        'jurusan',
        'rombel',
        'jabatan',
        'jenis_kelamin',
        'username',
        'url_sosmed',
        'motto',
        'foto',
        'tayang',
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

    public function log_konten()
    {
        return $this->hasOne('App\Models\Report\LogKonten', 'konten_id');
    }

    public function log_komentar()
    {
        return $this->hasOne('App\Models\Report\LogKomentar', 'konten_id');
    }

    public function log_viewer()
    {
        return $this->hasOne('App\Models\Report\LogViewer', 'konten_id');
    }

    public function log_like_dislike()
    {
        return $this->hasOne('App\Models\Report\LogLikeDislike', 'konten_id');
    }

    public function m_domain()
    {
        return $this->belongsTo('App\Models\Report\MDomain', 'domain_id', 'id');
    }
}
