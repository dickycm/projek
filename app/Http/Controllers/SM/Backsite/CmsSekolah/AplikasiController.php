<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsSekolahService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AplikasiController extends Controller
{
    public function index()
    {
        return view('pages.backsite.cms-sekolah.aplikasi.index');
    }

    public function datatable(Request $request)
    {
        $data = CmsSekolahService::getDomains($request)
            ->withCount([
                'log_viewer as schoolmedia_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Schoolmedia');
                    });
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as event_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Event');
                    });
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as ja_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'JA');
                    });
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as video_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Video');
                    });
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as mau_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'MAU');
                    });
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as ujian_luring_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Ujian Luring');
                    });
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as tes_online_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Test Online');
                    });
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as try_out_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Try Out');
                    });
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as materi_belajar_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Materi Belajar');
                    });
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as materi_belajar_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Materi Belajar');
                    });
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as tes_bakat_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Tes Bakat');
                    });
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as biz_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Biz');
                    });
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as scoin_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Scoin');
                    });
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as news_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'News');
                    });
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as pitakon_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Pitakon');
                    });
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as kuesioner_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Kuesioner');
                        $qq->orWhere('nama_menu', 'Kuisioner');
                    });
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as kuesioner_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Kuesioner');
                        $qq->orWhere('nama_menu', 'Kuisioner');
                    });
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as ppdb_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'PPDB');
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
