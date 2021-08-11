<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsSekolahService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TotalTrafikController extends Controller
{
    public function index()
    {
        return view('pages.backsite.cms-sekolah.total-trafik.index');
    }

    public function datatable(Request $request)
    {
        $data = CmsSekolahService::getDomains($request)
            ->withCount([
                'log_komentar as komentar_count',
                'log_viewer as viewer_count',

                'log_viewer as download_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Unduhan');
                    });
                    $q->where('konten_id', 0);
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
            ]);

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('jumlah_count', function ($data) use ($request) {
                $jumlah = 0;

                // pengaturan
                $data->loadCount([
                    'menu' => function ($q) {
                        $q->where('tayang', 1);
                    },
                    'slide_detail as slide_count',
                    'users as user_count',
                ]);
                $jumlah += $data->menu_count;
                $jumlah += $data->slide_count;
                $jumlah += $data->user_count;

                // Beranda
                $data->loadCount([
                    'berita',
                    'galeri_detail as galeri_count',
                    'video',
                ]);
                $jumlah += $data->berita_count;
                $jumlah += $data->galeri_count;
                $jumlah += $data->video_count;

                // Profil
                $data->loadCount([
                    'tentang_sekolah',
                    'visi_misi',
                    'kepsek',
                    'prestasi',
                    'jurusan',
                ]);
                $jumlah += $data->tentang_sekolah_count;
                $jumlah += $data->visi_misi_count;
                $jumlah += $data->kepsek_count;
                $jumlah += $data->prestasi_count;
                $jumlah += $data->jurusan_count;

                // Data
                $data->loadCount([
                    'sarpras'
                ]);
                $jumlah += $data->sarpras_count;

                // Informasi
                $data->loadCount([
                    'pengumuman',
                    'agenda',
                    'ekstrakurikuler',
                    'unduhan'
                ]);
                $jumlah += $data->pengumuman_count;
                $jumlah += $data->agenda_count;
                $jumlah += $data->ekstrakurikuler_count;
                $jumlah += $data->unduhan_count;

                // Osis
                $data->loadCount([
                    'osis_tentang',
                    'osis_pengurus',
                    'osis_kegiatan'
                ]);
                $jumlah += $data->osis_tentang_count;
                $jumlah += $data->osis_pengurus_count;
                $jumlah += $data->osis_kegiatan_count;

                // Opini
                $data->loadCount([
                    'opini_guru',
                    'opini_siswa'
                ]);
                $jumlah += $data->opini_guru_count;
                $jumlah += $data->opini_siswa_count;

                // Aplikasi

                // Link

                // Menu
                $data->loadCount([
                    'menu'
                ]);
                $jumlah += $data->menu_count;

                return $jumlah;
            })
            ->addColumn('klik_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as klik_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('slug', 'guru');
                            $qq->orWhere('slug', 'siswa'),
                            $qq->orWhere('slug', 'lainnya');
                        });
                    }
                ]);

                return $data->klik_count;
            })
            ->make(true);
    }
}
