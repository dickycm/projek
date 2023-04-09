<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsSekolahService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TefaController extends Controller
{
    public function index()
    {
        return view('pages.backsite.cms-sekolah.tefa.index');
    }

    public function datatable(Request $request)
    {
        $data = CmsSekolahService::getDomains($request, [
            'm_domain.jenjang' => 'SMK/MAK'
        ])->withCount([
            'tefa_kompetensi_keahlian as kompetensi_keahlian_count' => function ($q) use ($request) {
                if ($request->has('mulai')) {
                    $q->where('dibuat_tgl', $request->mulai);
                }
                if ($request->has('sampai')) {
                    $q->where('dibuat_tgl', $request->sampai);
                }
            },
            'log_viewer as kompetensi_keahlian_view_count' => function ($q) use ($request) {
                $q->whereHas('menu', function ($qq) {
                    $qq->where('nama_menu', 'Kompetensi Keahlian');
                });
                if ($request->has('mulai')) {
                    $q->where('dibuat_tgl', $request->mulai);
                }
                if ($request->has('sampai')) {
                    $q->where('dibuat_tgl', $request->sampai);
                }
            },
            'tefa_guru as guru_count' => function ($q) use ($request) {
                if ($request->has('mulai')) {
                    $q->where('dibuat_tgl', $request->mulai);
                }
                if ($request->has('sampai')) {
                    $q->where('dibuat_tgl', $request->sampai);
                }
            },
            'log_viewer as guru_view_count' => function ($q) use ($request) {
                $q->whereHas('menu', function ($qq) {
                    $qq->where('slug', 'tefa_guru');
                });
                if ($request->has('mulai')) {
                    $q->where('dibuat_tgl', $request->mulai);
                }
                if ($request->has('sampai')) {
                    $q->where('dibuat_tgl', $request->sampai);
                }
            },
            'tefa_mitra as dudi_count' => function ($q) use ($request) {
                if ($request->has('mulai')) {
                    $q->where('dibuat_tgl', $request->mulai);
                }
                if ($request->has('sampai')) {
                    $q->where('dibuat_tgl', $request->sampai);
                }
            },
            'log_viewer as dudi_view_count' => function ($q) use ($request) {
                $q->whereHas('menu', function ($qq) {
                    $qq->where('slug', 'du-di');
                });
                if ($request->has('mulai')) {
                    $q->where('dibuat_tgl', $request->mulai);
                }
                if ($request->has('sampai')) {
                    $q->where('dibuat_tgl', $request->sampai);
                }
            },
            'log_viewer as jobsheet_view_count' => function ($q) use ($request) {
                $q->whereHas('menu', function ($qq) {
                    $qq->where('slug', 'jobsheet');
                });
                if ($request->has('mulai')) {
                    $q->where('dibuat_tgl', $request->mulai);
                }
                if ($request->has('sampai')) {
                    $q->where('dibuat_tgl', $request->sampai);
                }
            },
            'log_viewer as jadwal_blok_view_count' => function ($q) use ($request) {
                $q->whereHas('menu', function ($qq) {
                    $qq->where('slug', 'jadwal-blok');
                });
                if ($request->has('mulai')) {
                    $q->where('dibuat_tgl', $request->mulai);
                }
                if ($request->has('sampai')) {
                    $q->where('dibuat_tgl', $request->sampai);
                }
            },
            'tefa_produk_detail as produk_count' => function ($q) use ($request) {
                if ($request->has('mulai')) {
                    $q->where('dibuat_tgl', $request->mulai);
                }
                if ($request->has('sampai')) {
                    $q->where('dibuat_tgl', $request->sampai);
                }
            },
            'log_viewer as produk_view_count' => function ($q) use ($request) {
                $q->whereHas('menu', function ($qq) {
                    $qq->where('slug', 'produk');
                });
                if ($request->has('mulai')) {
                    $q->where('dibuat_tgl', $request->mulai);
                }
                if ($request->has('sampai')) {
                    $q->where('dibuat_tgl', $request->sampai);
                }
            },
            'log_viewer as sertifikasi_view_count' => function ($q) use ($request) {
                $q->whereHas('menu', function ($qq) {
                    $qq->where('slug', 'sertifikasi');
                });
                if ($request->has('mulai')) {
                    $q->where('dibuat_tgl', $request->mulai);
                }
                if ($request->has('sampai')) {
                    $q->where('dibuat_tgl', $request->sampai);
                }
            }
        ]);

        return DataTables::of($data)->addIndexColumn()->make(true);
    }
}
