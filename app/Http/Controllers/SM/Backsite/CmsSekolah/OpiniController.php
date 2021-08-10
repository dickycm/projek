<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsSekolahService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class OpiniController extends Controller
{
    public function index()
    {
        return view('pages.backsite.cms-sekolah.opini.index');
    }

    public function datatable(Request $request)
    {
        $data = CmsSekolahService::getDomains($request)
            ->withCount([
                'opini_guru' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
//                'log_komentar as opini_guru_komentar_count' => function ($q) {
//                    $q->whereHas('menu', function ($qq) {
//                        $qq->where('nama_menu', 'Opini Guru');
//                    });
//                },
//                'log_viewer as opini_guru_view_count' => function ($q) {
//                    $q->whereHas('menu', function ($qq) {
//                        $qq->where('nama_menu', 'Opini Guru');
//                    });
//                    $q->where('konten_id', '!=', 0);
//                },

                'opini_siswa' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
//                'log_komentar as opini_siswa_komentar_count' => function ($q) {
//                    $q->whereHas('menu', function ($qq) {
//                        $qq->where('nama_menu', 'Opini Siswa');
//                    });
//                },
//                'log_viewer as opini_siswa_view_count' => function ($q) {
//                    $q->whereHas('menu', function ($qq) {
//                        $qq->where('nama_menu', 'Opini Siswa');
//                    });
//                    $q->where('konten_id', '!=', 0);
//                },
            ]);

        return DataTables::of($data)
            ->addIndexColumn('opini_guru_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as opini_guru_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Opini Guru');
                        });
                        $q->where('konten_id', '!=', 0);
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                ]);

                return $data->opini_guru_view_count;
            })
            ->addColumn('opini_guru_komentar_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_komentar as opini_guru_komentar_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Opini Guru');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                ]);

                return $data->opini_guru_komentar_count;
            })
            ->addColumn('opini_siswa_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as opini_siswa_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Opini Siswa');
                        });
                        $q->where('konten_id', '!=', 0);
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                ]);

                return $data->opini_siswa_view_count;
            })
            ->addColumn('opini_siswa_komentar_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_komentar as opini_siswa_komentar_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Opini Siswa');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                ]);

                return $data->opini_siswa_komentar_count;
            })
            ->make(true);
    }
}
