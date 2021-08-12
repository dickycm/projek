<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsSekolahService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class InformasiController extends Controller
{
    public function index()
    {
        return view('pages.backsite.cms-sekolah.informasi.index');
    }

    public function datatable(Request $request)
    {
        $data = CmsSekolahService::getDomains($request)
            ->withCount([
                'pengumuman' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
//                'log_viewer as pengumuman_view_count' => function ($q) {
//                    $q->whereHas('menu', function ($qq) {
//                        $qq->where('nama_menu', 'Pengumuman');
//                    });
//                    $q->where('konten_id', '!=', 0);
//                },
//                'log_komentar as pengumuman_komentar_count' => function ($q) {
//                    $q->whereHas('menu', function ($qq) {
//                        $qq->where('nama_menu', 'Pengumuman');
//                    });
//                },

                'agenda' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
//                'log_viewer as agenda_view_count' => function ($q) {
//                    $q->whereHas('menu', function ($qq) {
//                        $qq->where('nama_menu', 'Agenda Kegiatan');
//                    });
//                    $q->where('konten_id', '!=', 0);
//                },
//                'log_komentar as agenda_komentar_count' => function ($q) {
//                    $q->whereHas('menu', function ($qq) {
//                        $qq->where('nama_menu', 'Agenda Kegiatan');
//                    });
//                },

//                'log_viewer as jadwal_pelajaran_view_count' => function ($q) {
//                    $q->whereHas('menu', function ($qq) {
//                        $qq->where('nama_menu', 'Jadwal Pelajaran');
//                    });
//                },
//
//                'log_viewer as jadwal_ujian_view_count' => function ($q) {
//                    $q->whereHas('menu', function ($qq) {
//                        $qq->where('nama_menu', 'Jadwal Ujian');
//                    });
//                },

                'ekstrakurikuler' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
//                'log_viewer as ekstrakurikuler_view_count' => function ($q) {
//                    $q->whereHas('menu', function ($qq) {
//                        $qq->where('nama_menu', 'Ekstrakurikuler');
//                    });
//                    $q->where('konten_id', '!=', 0);
//                },
//                'log_komentar as ekstrakurikuler_komentar_count' => function ($q) {
//                    $q->whereHas('menu', function ($qq) {
//                        $qq->where('nama_menu', 'Ekstrakurikuler');
//                    });
//                },

                'unduhan' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
//                'log_viewer as unduhan_view_count' => function ($q) {
//                    $q->whereHas('menu', function ($qq) {
//                        $qq->where('nama_menu', 'Unduhan');
//                    });
//                }
            ]);

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('pengumuman_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as pengumuman_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Pengumuman');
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

                return $data->pengumuman_view_count;
            })
            ->addColumn('pengumuman_komentar_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_komentar as pengumuman_komentar_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Pengumuman');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                ]);

                return $data->pengumuman_komentar_count;
            })
            ->addColumn('agenda_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as agenda_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Agenda Kegiatan');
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

                return $data->agenda_view_count;
            })
            ->addColumn('agenda_komentar_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_komentar as agenda_komentar_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Agenda Kegiatan');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                ]);

                return $data->agenda_komentar_count;
            })
            ->addColumn('jadwal_pelajaran_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as jadwal_pelajaran_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Jadwal Pelajaran');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                ]);

                return $data->jadwal_pelajaran_view_count;
            })
            ->addColumn('jadwal_ujian_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as jadwal_ujian_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Jadwal Ujian');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                ]);

                return $data->jadwal_ujian_view_count;
            })
            ->addColumn('ekstrakurikuler_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as ekstrakurikuler_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Ekstrakurikuler');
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

                return $data->ekstrakurikuler_view_count;
            })
            ->addColumn('ekstrakurikuler_komentar_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_komentar as ekstrakurikuler_komentar_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Ekstrakurikuler');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                ]);

                return $data->ekstrakurikuler_komentar_count;
            })
            ->addColumn('unduhan_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as unduhan_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Unduhan');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    }
                ]);

                return $data->unduhan_view_count;
            })
            ->make(true);
    }
}
