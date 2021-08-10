<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsSekolahService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AplikasiController extends Controller
{
    public function index ()
    {
        return view ('pages.backsite.cms-sekolah.aplikasi.index');
    }

    public function datatable(Request $request)
    {
        $data = CmsSekolahService::getDomains($request);

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('schoolmedia_count', function ($data) use ($request) {
                //
                $data->loadCount([
                    'log_viewer as schoolmedia_klik_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Schoolmedia');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->schoolmedia_klik_count;
            })
            ->addColumn('event_count', function ($data) use ($request) {
                //
                $data->loadCount([
                    'log_viewer as event_klik_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Event');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->event_klik_count;
            })
            ->addColumn('ja_count', function ($data) use ($request) {
                //
                $data->loadCount([
                    'log_viewer as ja_klik_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'JA');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->ja_klik_count;
            })
            ->addColumn('video_count', function ($data) use ($request) {
                //
                $data->loadCount([
                    'log_viewer as video_klik_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Video');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->video_klik_count;
            })
            ->addColumn('mau_count', function ($data) use ($request) {
                //
                $data->loadCount([
                    'log_viewer as mau_klik_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'MAU');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->mau_klik_count;
            })
            ->addColumn('ujian_luring_count', function ($data) use ($request) {
                //
                $data->loadCount([
                    'log_viewer as ujian_luring_klik_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Ujian Luring');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->ujian_luring_klik_count;
            })
            ->addColumn('tes_online_count', function ($data) use ($request) {
                //
                $data->loadCount([
                    'log_viewer as tes_online_klik_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Test Online');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->tes_online_klik_count;
            })
            ->addColumn('try_out_count', function ($data) use ($request) {
                //
                $data->loadCount([
                    'log_viewer as try_out_klik_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Try Out');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->try_out_klik_count;
            })
            ->addColumn('materi_belajar_count', function ($data) use ($request) {
                //
                $data->loadCount([
                    'log_viewer as materi_belajar_klik_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Materi Belajar');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->materi_belajar_klik_count;
            })
            ->addColumn('tes_bakat_count', function ($data) use ($request) {
                //
                $data->loadCount([
                    'log_viewer as tes_bakat_klik_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Tes Bakat');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->tes_bakat_klik_count;
            })
            ->addColumn('biz_count', function ($data) use ($request) {
                //
                $data->loadCount([
                    'log_viewer as biz_klik_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Biz');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->biz_klik_count;
            })
            ->addColumn('scoin_count', function ($data) use ($request) {
                //
                $data->loadCount([
                    'log_viewer as scoin_klik_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Scoin');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->scoin_klik_count;
            })
            ->addColumn('news_count', function ($data) use ($request) {
                //
                $data->loadCount([
                    'log_viewer as news_klik_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'News');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->news_klik_count;
            })
            ->addColumn('pitakon_count', function ($data) use ($request) {
                //
                $data->loadCount([
                    'log_viewer as pitakon_klik_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Pitakon');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->pitakon_klik_count;
            })
            ->addColumn('kuesioner_count', function ($data) use ($request) {
                //
                $data->loadCount([
                    'log_viewer as kuesioner_klik_count' => function ($q) use ($request) {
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
                    }
                ]);

                return $data->kuesioner_klik_count;
            })
            ->addColumn('ppdb_count', function ($data) use ($request) {
                //
                $data->loadCount([
                    'log_viewer as ppdb_klik_count' => function ($q) use ($request) {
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

                return $data->ppdb_klik_count;
            })
            ->make(true);
    }
}
