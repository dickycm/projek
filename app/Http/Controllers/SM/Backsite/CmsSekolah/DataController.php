<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsSekolahService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class DataController extends Controller
{
    public function index()
    {
        return view('pages.backsite.cms-sekolah.data.index');
    }

    public function datatable(Request $request)
    {
        $data = CmsSekolahService::getDomains($request)
            ->withCount([
                'sarpras' => function ($q) use ($request) {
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
            ->addColumn('sarpras_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as sarpras_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Sarpras');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    }
                ]);

                return $data->sarpras_view_count;
            })
            ->addColumn('guru_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as guru_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Guru');
                        });
                        $q->where('konten_id', 0);
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    }
                ]);

                return $data->guru_view_count;
            })
            ->addColumn('guru_klik_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as guru_klik_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Guru');
                        });
                        $q->where('konten_id', '!=', 0);
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    }
                ]);

                return $data->guru_klik_count;
            })
            ->addColumn('siswa_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as siswa_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) use ($request) {
                            $qq->where('nama_menu', 'Siswa');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    }
                ]);

                return $data->siswa_view_count;
            })
            ->addColumn('siswa_klik_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as siswa_klik_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Siswa');
                        });
                        $q->where('konten_id', '!=', 0);
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    }
                ]);

                return $data->siswa_klik_count;
            })
            ->addColumn('lainnya_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as lainnya_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) use ($request) {
                            $qq->where('nama_menu', 'Lainnya');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    }
                ]);

                return $data->lainnya_view_count;
            })
            ->addColumn('lainnya_klik_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as lainnya_klik_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Lainnya');
                        });
                        $q->where('konten_id', '!=', 0);
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    }
                ]);

                return $data->lainnya_klik_count;
            })
            ->make(true);
    }
}
