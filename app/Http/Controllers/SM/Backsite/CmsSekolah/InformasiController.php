<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsSekolahService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class InformasiController extends Controller
{
    public function index ()
    {
        return view ('pages.backsite.cms-sekolah.informasi.index');
    }

    public function datatable(Request $request)
    {
        $data = CmsSekolahService::getDomains($request)
            ->withCount([
                'pengumuman',
                'log_viewer as pengumuman_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Pengumuman');
                    });
                    $q->where('konten_id', '!=', 0);
                },
                'log_komentar as pengumuman_komentar_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Pengumuman');
                    });
                },

                'agenda',
                'log_viewer as agenda_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Agenda Kegiatan');
                    });
                    $q->where('konten_id', '!=', 0);
                },
                'log_komentar as agenda_komentar_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Agenda Kegiatan');
                    });
                },

                'log_viewer as jadwal_pelajaran_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Jadwal Pelajaran');
                    });
                },

                'log_viewer as jadwal_ujian_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Jadwal Ujian');
                    });
                },

                'ekstrakurikuler',
                'log_viewer as ekstrakurikuler_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Ekstrakurikuler');
                    });
                    $q->where('konten_id', '!=', 0);
                },
                'log_komentar as ekstrakurikuler_komentar_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Ekstrakurikuler');
                    });
                },

                'unduhan',
                'log_viewer as unduhan_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Unduhan');
                    });
                }
            ]);

        return DataTables::of($data)->addIndexColumn()->make(true);
    }
}
