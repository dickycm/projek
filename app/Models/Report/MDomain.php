<?php

namespace App\Models\Report;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class MDomain extends Model
{
    // use SoftDeletes;

    public $table = 'm_domain';

    public $connection = 'pgsql';

    protected $dates = [
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

    protected $fillable = [
        'm_paket_id',
        'domain',
        'npsn',
        'jenjang',
        'jenis_institusi',
        'logo',
        'tagline',
        'telepon',
        'alamat',
        'latitude',
        'longtitude',
        'client_id',
        'client_secret',
        'jumlah_database',
        'jumlah_email',
        'jumlah_subdomain',
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

    // one to many or many to one
    public function log_komentar()
    {
        return $this->hasMany('App\Models\Report\LogKomentar', 'domain_id');
    }

    public function log_konten()
    {
        return $this->hasMany('App\Models\Report\LogKonten', 'domain_id');
    }

    public function log_like_dislike()
    {
        return $this->hasMany('App\Models\Report\LogLikeDislike', 'domain_id');
    }

    public function log_viewer()
    {
        return $this->hasMany('App\Models\Report\LogViewer', 'domain_id');
    }

    // for result point
    public function log_points()
    {
        return $this->hasOne('App\Models\Report\LogPoints', 'domain_id');
    }

    public function log_point_views()
    {
        return $this->hasOne('App\Models\Report\LogPointViews', 'domain_id');
    }

    public function log_point_comments()
    {
        return $this->hasOne('App\Models\Report\LogPointComments', 'domain_id');
    }

    public function log_point_likes()
    {
        return $this->hasOne('App\Models\Report\LogPointLikes', 'domain_id');
    }

    public function log_point_dislikes()
    {
        return $this->hasOne('App\Models\Report\LogPointDislikes', 'domain_id');
    }


    public function m_user()
    {
        return $this->hasOne('App\Models\Report\MUser', 'domain_id');
    }

    public function kustom_konten()
    {
        return $this->hasMany('App\Models\Report\KustomKonten', 'domain_id');
    }

    public function menu()
    {
        return $this->hasMany('App\Models\Report\Menu', 'domain_id');
    }

    public function template() {
        return $this->hasOne('App\Models\Report\Template', 'domain_id');
    }

    public function users() {
        return $this->hasMany('App\Models\Report\MUser', 'domain_id');
    }


    // jenis content relations
    public function agenda()
    {
        return $this->hasMany('App\Models\Content\Agenda', 'domain_id');
    }

    public function berita()
    {
        return $this->hasMany('App\Models\Content\Berita', 'domain_id');
    }

    public function ekstrakurikuler()
    {
        return $this->hasMany('App\Models\Content\Ekstrakurikuler', 'domain_id');
    }

    public function galeri_album()
    {
        return $this->hasMany('App\Models\Content\GaleriAlbum', 'domain_id');
    }

    public function galeri_detail()
    {
        return $this->hasMany('App\Models\Content\GaleriDetail', 'domain_id');
    }

    public function jurusan()
    {
        return $this->hasMany('App\Models\Content\Jurusan', 'domain_id');
    }

    public function kepsek()
    {
        return $this->hasMany('App\Models\Content\Kepsek', 'domain_id');
    }

    public function kostum_konten()
    {
        return $this->hasMany('App\Models\Content\KostumKonten', 'domain_id');
    }

    public function opini()
    {
        return $this->hasMany('App\Models\Content\Opini', 'domain_id');
    }

    public function opini_guru()
    {
        return $this->hasMany('App\Models\Content\Opini','domain_id')->where('jenis', 0);
    }

    public function opini_siswa()
    {
        return $this->hasMany('App\Models\Content\Opini', 'domain_id')->where('jenis', 1);
    }

    public function osis_kegiatan()
    {
        return $this->hasMany('App\Models\Content\OsisKegiatan', 'domain_id');
    }

    public function osis_pengurus()
    {
        return $this->hasMany('App\Models\Content\OsisPengurus', 'domain_id');
    }

    public function osis_tentang()
    {
        return $this->hasMany('App\Models\Content\OsisTentang', 'domain_id');
    }

    public function pengumuman()
    {
        return $this->hasMany('App\Models\Content\Pengumuman', 'domain_id');
    }

    public function prestasi()
    {
        return $this->hasMany('App\Models\Content\Prestasi', 'domain_id');
    }

    public function sarpras()
    {
        return $this->hasMany('App\Models\Content\Sarpras', 'domain_id');
    }

    public function sarpras_prasarana()
    {
        return $this->hasMany('App\Models\Content\SarprasPrasarana', 'domain_id');
    }

    public function sarpras_sarana()
    {
        return $this->hasMany('App\Models\Content\SarprasSarana', 'domain_id');
    }

    public function slide_album()
    {
        return $this->hasMany('App\Models\Content\SlideAlbum', 'domain_id');
    }

    public function slide_detail()
    {
        return $this->hasMany('App\Models\Content\SlideDetail', 'domain_id');
    }

    public function tefa_fasilitas_album()
    {
        return $this->hasMany('App\Models\Content\TefaFasilitasAlbum', 'domain_id');
    }

    public function tefa_fasilitas_detail()
    {
        return $this->hasMany('App\Models\Content\TefaFasilitasDetail', 'domain_id');
    }

    public function tefa_guru()
    {
        return $this->hasMany('App\Models\Content\TefaGuru', 'domain_id');
    }

    public function tefa_jadwal()
    {
        return $this->hasMany('App\Models\Content\TefaJadwal', 'domain_id');
    }

    public function tefa_job_sheet()
    {
        return $this->hasMany('App\Models\Content\TefaJobSheet', 'domain_id');
    }

    public function tefa_kompetensi_keahlian()
    {
        return $this->hasMany('App\Models\Content\TefaKompetensiKeahlian', 'domain_id');
    }

    public function tefa_mitra()
    {
        return $this->hasMany('App\Models\Content\TefaMitra', 'domain_id');
    }

    public function tefa_produk_album()
    {
        return $this->hasMany('App\Models\Content\TefaProdukAlbum', 'domain_id');
    }

    public function tefa_produk_detail()
    {
        return $this->hasMany('App\Models\Content\TefaProdukDetail', 'domain_id');
    }

    public function tefa_sertifikasi()
    {
        return $this->hasMany('App\Models\Content\TefaSertifikasi', 'domain_id');
    }

    public function tentang_sekolah()
    {
        return $this->hasMany('App\Models\Content\TentangSekolah', 'domain_id');
    }

    public function unduhan()
    {
        return $this->hasMany('App\Models\Content\Unduhan', 'domain_id');
    }

    public function video()
    {
        return $this->hasMany('App\Models\Content\Video', 'domain_id');
    }

    public function visi_misi()
    {
        return $this->hasMany('App\Models\Content\VisiMisi', 'domain_id');
    }
}
