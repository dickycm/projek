<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsSekolahService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class OsisController extends Controller
{
    public function index()
    {
        return view('pages.backsite.cms-sekolah.osis.index');
    }

    public function datatable(Request $request)
    {
        $data = CmsSekolahService::getDomains($request)
            ->withCount([
                'osis_tentang' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as osis_tentang_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Tentang OSIS');
                        $qq->orWhere('nama_menu', 'Tentang IPM');
                    });
                },

                'osis_pengurus' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as osis_pengurus_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Pengurus OSIS');
                        $qq->orWhere('nama_menu', 'Pengurus IPM');
                    });
                },
                'log_viewer as osis_pengurus_klik_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Pengurus OSIS');
                        $qq->orWhere('nama_menu', 'Pengurus IPM');
                    });
                    $q->where('konten_id', '!=', 0);
                },

                'osis_kegiatan' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as osis_kegiatan_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Bidang Kegiatan');
                    });
                    $q->where('konten_id', '!=', 0);
                },
                'log_komentar as osis_kegiatan_komentar_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Bidang Kegiatan');
                    });
                }
            ]);

        return DataTables::of($data)->addIndexColumn()->make(true);
    }
}
