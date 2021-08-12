<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsSekolahService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProfilController extends Controller
{
    public function index()
    {
        return view('pages.backsite.cms-sekolah.profil.index');
    }

    public function datatable(Request $request)
    {
        $data = CmsSekolahService::getDomains($request)
            ->withCount([
                'tentang_sekolah as tentang_sekolah_count' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
//                'log_viewer as tentang_sekolah_view_count' => function ($q) use ($request) {
//                    $q->whereHas('menu', function ($menu) {
//                        $menu->where('nama_menu', 'Tentang Sekolah');
//                    });
//                    $q->where('konten_id', '!=', 0);
//                    if ($request->has('mulai')) {
//                        $q->where('dibuat_tgl', '>=', $request->mulai);
//                    }
//                    if ($request->has('sampai')) {
//                        $q->where('dibuat_tgl', '<=', $request->sampai);
//                    }
//                },
                'visi_misi as visi_misi_count' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
//                'log_viewer as visi_misi_view_count' => function ($q) use ($request) {
//                    $q->whereHas('menu', function ($menu) {
//                        $menu->where('nama_menu', 'Visi dan Misi');
//                    });
//                    $q->where('konten_id', '!=', 0);
//                    if ($request->has('mulai')) {
//                        $q->where('dibuat_tgl', '>=', $request->mulai);
//                    }
//                    if ($request->has('sampai')) {
//                        $q->where('dibuat_tgl', '<=', $request->sampai);
//                    }
//                },
                'kepsek as kepsek_count' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
//                'log_viewer as kepsek_view_count' => function ($q) use ($request) {
//                    $q->whereHas('menu', function ($menu) {
//                        $menu->where('nama_menu', 'Kepala Sekolah');
//                    });
//                    $q->where('konten_id', '!=', 0);
//                    if ($request->has('mulai')) {
//                        $q->where('dibuat_tgl', '>=', $request->mulai);
//                    }
//                    if ($request->has('sampai')) {
//                        $q->where('dibuat_tgl', '<=', $request->sampai);
//                    }
//                },
                'prestasi as prestasi_count' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
//                'log_komentar as prestasi_komentar_count' => function ($q) use ($request) {
//                    $q->whereHas('menu', function ($menu) {
//                        $menu->where('nama_menu', 'Prestasi Sekolah');
//                    });
//                    if ($request->has('mulai')) {
//                        $q->where('dibuat_tgl', '>=', $request->mulai);
//                    }
//                    if ($request->has('sampai')) {
//                        $q->where('dibuat_tgl', '<=', $request->sampai);
//                    }
//                },
//                'log_viewer as prestasi_view_count' => function ($q) use ($request) {
//                    $q->whereHas('menu', function ($menu) {
//                        $menu->where('nama_menu', 'Prestasi Sekolah');
//                    });
//                    $q->where('konten_id', '!=', 0);
//                    if ($request->has('mulai')) {
//                        $q->where('dibuat_tgl', '>=', $request->mulai);
//                    }
//                    if ($request->has('sampai')) {
//                        $q->where('dibuat_tgl', '<=', $request->sampai);
//                    }
//                },
                'jurusan as peminatan_count' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
//                'log_komentar as peminatan_komentar_count' => function ($q) use ($request) {
//                    $q->whereHas('menu', function ($menu) {
//                        $menu->where('nama_menu', 'Jurusan');
//                    });
//                    if ($request->has('mulai')) {
//                        $q->where('dibuat_tgl', '>=', $request->mulai);
//                    }
//                    if ($request->has('sampai')) {
//                        $q->where('dibuat_tgl', '<=', $request->sampai);
//                    }
//                },
//                'log_viewer as peminatan_view_count' => function ($q) use ($request) {
//                    $q->whereHas('menu', function ($menu) {
//                        $menu->where('nama_menu', 'Jurusan');
//                    });
//                    $q->where('konten_id', '!=', 0);
//                    if ($request->has('mulai')) {
//                        $q->where('dibuat_tgl', '>=', $request->mulai);
//                    }
//                    if ($request->has('sampai')) {
//                        $q->where('dibuat_tgl', '<=', $request->sampai);
//                    }
//                }
            ]);

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('tentang_sekolah_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as tentang_sekolah_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($menu) {
                            $menu->where('nama_menu', 'Tentang Sekolah');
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

                return $data->tentang_sekolah_view_count;
            })
            ->addColumn('visi_misi_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as visi_misi_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($menu) {
                            $menu->where('nama_menu', 'Visi dan Misi');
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

                return $data->visi_misi_view_count;
            })
            ->addColumn('kepsek_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as kepsek_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($menu) {
                            $menu->where('nama_menu', 'Kepala Sekolah');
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

                return $data->kepsek_view_count;
            })
            ->addColumn('prestasi_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as prestasi_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($menu) {
                            $menu->where('nama_menu', 'Prestasi Sekolah');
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

                return $data->prestasi_view_count;
            })
            ->addColumn('prestasi_komentar_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_komentar as prestasi_komentar_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($menu) {
                            $menu->where('nama_menu', 'Prestasi Sekolah');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                ]);

                return $data->prestasi_komentar_count;
            })
            ->addColumn('peminatan_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as peminatan_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($menu) {
                            $menu->where('nama_menu', 'Jurusan');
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

                return $data->peminatan_view_count;
            })
            ->addColumn('peminatan_komentar_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_komentar as peminatan_komentar_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($menu) {
                            $menu->where('nama_menu', 'Jurusan');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                ]);

                return $data->peminatan_komentar_count;
            })
            ->make(true);
    }
}
