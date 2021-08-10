<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsSekolahService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BerandaController extends Controller
{
    public function index()
    {
        return view('pages.backsite.cms-sekolah.beranda.index');
    }

    public function datatable(Request $request)
    {
        $data = CmsSekolahService::getDomains($request)
            ->withCount([
                'berita' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
//                'log_viewer as berita_view_count' => function ($q) use ($request) {
//                    $q->whereHas('menu', function ($qq) {
//                        $qq->where('nama_menu', 'Berita');
//                    });
//                    $q->where('konten_id', '!=', 0);
//                    if ($request->has('mulai')) {
//                        $q->where('dibuat_tgl', '>=', $request->mulai);
//                    }
//                    if ($request->has('sampai')) {
//                        $q->where('dibuat_tgl', '<=', $request->sampai);
//                    }
//                },
//                'log_komentar as berita_komentar_count' => function ($q) use ($request) {
//                    $q->whereHas('menu', function ($qq) {
//                        $qq->where('nama_menu', 'Berita');
//                    });
//                    if ($request->has('mulai')) {
//                        $q->where('dibuat_tgl', '>=', $request->mulai);
//                    }
//                    if ($request->has('sampai')) {
//                        $q->where('dibuat_tgl', '<=', $request->sampai);
//                    }
//                },
//
                'galeri_detail as galeri_count' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
//                'log_viewer as galeri_view_count' => function ($q) use ($request) {
//                    $q->whereHas('menu', function ($qq) {
//                        $qq->where('nama_menu', 'Galeri');
//                    });
//                    $q->where('konten_id', '!=', 0);
//                    if ($request->has('mulai')) {
//                        $q->where('dibuat_tgl', '>=', $request->mulai);
//                    }
//                    if ($request->has('sampai')) {
//                        $q->where('dibuat_tgl', '<=', $request->sampai);
//                    }
//                },
//                'log_komentar as galeri_komentar_count' => function ($q) use ($request) {
//                    $q->whereHas('menu', function ($qq) {
//                        $qq->where('nama_menu', 'Galeri');
//                    });
//                    if ($request->has('mulai')) {
//                        $q->where('dibuat_tgl', '>=', $request->mulai);
//                    }
//                    if ($request->has('sampai')) {
//                        $q->where('dibuat_tgl', '<=', $request->sampai);
//                    }
//                },
//
                'video' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
//                'log_viewer as video_view_count' => function ($q) use ($request) {
//                    $q->whereHas('menu', function ($qq) {
//                        $qq->where('nama_menu', 'Video');
//                    });
//                    $q->where('konten_id', '!=', 0);
//                    if ($request->has('mulai')) {
//                        $q->where('dibuat_tgl', '>=', $request->mulai);
//                    }
//                    if ($request->has('sampai')) {
//                        $q->where('dibuat_tgl', '<=', $request->sampai);
//                    }
//                },
//                'log_komentar as video_komentar_count' => function ($q) use ($request) {
//                    $q->whereHas('menu', function ($qq) {
//                        $qq->where('nama_menu', 'Video');
//                    });
//                    if ($request->has('mulai')) {
//                        $q->where('dibuat_tgl', '>=', $request->mulai);
//                    }
//                    if ($request->has('sampai')) {
//                        $q->where('dibuat_tgl', '<=', $request->sampai);
//                    }
//                },

//                'berita',
//                'galeri_detail as galeri_count',
//                'video',
//                'log_viewer',
//                'log_komentar'
            ]);

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('berita_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as berita_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Berita');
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

                return $data->berita_view_count;
            })
            ->addColumn('berita_komentar_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_komentar as berita_komentar_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Berita');
                        });

                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                ]);

                return $data->berita_komentar_count;
            })
            ->addColumn('galeri_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as galeri_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Galeri');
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

                return $data->galeri_view_count;
            })
            ->addColumn('galeri_komentar_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_komentar as galeri_komentar_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Galeri');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                ]);

                return $data->galeri_komentar_count;
            })
            ->addColumn('video_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as video_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Video');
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

                return $data->video_view_count;
            })
            ->addColumn('video_komentar_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_komentar as video_komentar_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Video');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                ]);

                return $data->video_komentar_count;
            })
            ->make(true);
    }
}
