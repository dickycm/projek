<?php

namespace App\Models\Report;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class LogKomentar extends Model
{
    // use SoftDeletes;

    public $table = 'log_komentar';

    protected $dates = [
        'disetujui_oleh',
        'disetujui_tgl',
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

    protected $fillable = [
        'menu_id',
        'konten_id',
        'domain_id',
        'deskripsi',
        'tayang',
        'disetujui_oleh',
        'disetujui_tgl',
        'dibuat_oleh',
        'dibuat_tgl',
        'diubah_oleh',
        'diubah_tgl',
    ];

    public function m_domain()
    {
        return $this->belongsTo('App\Models\Report\MDomain', 'domain_id', 'id');
    }

    public function m_user()
    {
        return $this->belongsTo('App\Models\Report\MUser', 'dibuat_oleh', 'id');
    }
    
    public function menu()
    {
        return $this->belongsTo('App\Models\Report\Menu', 'menu_id', 'id');
    }


    // jenis content relations
    public function agenda()
    {
        return $this->belongsTo('App\Models\Content\Agenda', 'konten_id', 'id');
    }

    public function berita()
    {
        return $this->belongsTo('App\Models\Content\Berita', 'konten_id', 'id');
    }

    public function ekstrakurikuler()
    {
        return $this->belongsTo('App\Models\Content\Ekstrakurikuler', 'konten_id', 'id');
    }

    public function galeri_album()
    {
        return $this->belongsTo('App\Models\Content\GaleriAlbum', 'konten_id', 'id');
    }

    public function galeri_detail()
    {
        return $this->belongsTo('App\Models\Content\GaleriDetail', 'konten_id', 'id');
    }

    public function jurusan()
    {
        return $this->belongsTo('App\Models\Content\Jurusan', 'konten_id', 'id');
    }

    public function kepsek()
    {
        return $this->belongsTo('App\Models\Content\Kepsek', 'konten_id', 'id');
    }

    public function kostum_konten()
    {
        return $this->belongsTo('App\Models\Content\KostumKonten', 'konten_id', 'id');
    }

    public function opini()
    {
        return $this->belongsTo('App\Models\Content\Opini', 'konten_id', 'id');
    }

    public function osis_kegiatan()
    {
        return $this->belongsTo('App\Models\Content\OsisKegiatan', 'konten_id', 'id');
    }

    public function osis_pengurus()
    {
        return $this->belongsTo('App\Models\Content\OsisPengurus', 'konten_id', 'id');
    }

    public function osis_tentang()
    {
        return $this->belongsTo('App\Models\Content\OsisTentang', 'konten_id', 'id');
    }

    public function pengumuman()
    {
        return $this->belongsTo('App\Models\Content\Pengumuman', 'konten_id', 'id');
    }

    public function prestasi()
    {
        return $this->belongsTo('App\Models\Content\Prestasi', 'konten_id', 'id');
    }

    public function sarpras()
    {
        return $this->belongsTo('App\Models\Content\Sarpras', 'konten_id', 'id');
    }

    public function sarpras_prasarana()
    {
        return $this->belongsTo('App\Models\Content\SarprasPrasarana', 'konten_id', 'id');
    }

    public function sarpras_sarana()
    {
        return $this->belongsTo('App\Models\Content\SarprasSarana', 'konten_id', 'id');
    }

    public function slide_album()
    {
        return $this->belongsTo('App\Models\Content\SlideAlbum', 'konten_id', 'id');
    }

    public function slide_detail()
    {
        return $this->belongsTo('App\Models\Content\SlideDetail', 'konten_id', 'id');
    }

    public function tefa_fasilitas_album()
    {
        return $this->belongsTo('App\Models\Content\TefaFasilitasAlbum', 'konten_id', 'id');
    }

    public function tefa_fasilitas_detail()
    {
        return $this->belongsTo('App\Models\Content\TefaFasilitasDetail', 'konten_id', 'id');
    }

    public function tefa_guru()
    {
        return $this->belongsTo('App\Models\Content\TefaGuru', 'konten_id', 'id');
    }

    public function tefa_jadwal()
    {
        return $this->belongsTo('App\Models\Content\TefaJadwal', 'konten_id', 'id');
    }

    public function tefa_job_sheet()
    {
        return $this->belongsTo('App\Models\Content\TefaJobSheet', 'konten_id', 'id');
    }

    public function tefa_kompetensi_keahlian()
    {
        return $this->belongsTo('App\Models\Content\TefaKompetensiKeahlian', 'konten_id', 'id');
    }

    public function tefa_mitra()
    {
        return $this->belongsTo('App\Models\Content\TefaMitra', 'konten_id', 'id');
    }

    public function tefa_produk_album()
    {
        return $this->belongsTo('App\Models\Content\TefaProdukAlbum', 'konten_id', 'id');
    }

    public function tefa_produk_detail()
    {
        return $this->belongsTo('App\Models\Content\TefaProdukDetail', 'konten_id', 'id');
    }

    public function tefa_sertifikasi()
    {
        return $this->belongsTo('App\Models\Content\TefaSertifikasi', 'konten_id', 'id');
    }

    public function tentang_sekolah()
    {
        return $this->belongsTo('App\Models\Content\TentangSekolah', 'konten_id', 'id');
    }

    public function unduhan()
    {
        return $this->belongsTo('App\Models\Content\Unduhan', 'konten_id', 'id');
    }

    public function video()
    {
        return $this->belongsTo('App\Models\Content\Video', 'konten_id', 'id');
    }

    public function visi_misi()
    {
        return $this->belongsTo('App\Models\Content\VisiMisi', 'konten_id', 'id');
    }
}
