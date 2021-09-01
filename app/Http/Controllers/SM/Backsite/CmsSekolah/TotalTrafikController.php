<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsSekolahService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TotalTrafikController extends Controller
{
    public function index()
    {
        return view('pages.backsite.cms-sekolah.total-trafik.index');
    }

    public function datatable(Request $request)
    {
        $data = CmsSekolahService::getDomains($request)
            ->withCount([
                'log_komentar as komentar_count',
                'log_viewer as viewer_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', '!=', 'Unduhan');
                        $qq->where('slug', '!=', 'guru');
                        $qq->where('slug', '!=', 'siswa');
                        $qq->where('slug', '!=', 'lainnya');
                    });
                },

                'log_viewer as download_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Unduhan');
                    });
                    $q->where('konten_id', 0);
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },

                'log_viewer as klik_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('slug', 'guru');
                        $qq->orWhere('slug', 'siswa');
                        $qq->orWhere('slug', 'lainnya');
                    });
                },
            ]);

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('jumlah_count', function ($data) use ($request) {
                $jumlah = 0;

                // pengaturan
                $data->loadCount([
                    'menu' => function ($q) use ($request) {
                        $q->where('tayang', 1);
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                    'slide_detail as slide_count' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                    'users as user_count' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                ]);
                $jumlah += $data->menu_count;
                $jumlah += $data->slide_count;
                $jumlah += $data->user_count;

                // Beranda
                $data->loadCount([
                    'berita' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                    'galeri_detail as galeri_count' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                    'video' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                ]);
                $jumlah += $data->berita_count;
                $jumlah += $data->galeri_count;
                $jumlah += $data->video_count;

                // Profil
                $data->loadCount([
                    'tentang_sekolah' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                    'visi_misi' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                    'kepsek' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                    'prestasi' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                    'jurusan' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                ]);
                $jumlah += $data->tentang_sekolah_count;
                $jumlah += $data->visi_misi_count;
                $jumlah += $data->kepsek_count;
                $jumlah += $data->prestasi_count;
                $jumlah += $data->jurusan_count;

                // Data
                $data->loadCount([
                    'sarpras' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    }
                ]);
                $jumlah += $data->sarpras_count;

                // Informasi
                $data->loadCount([
                    'pengumuman' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                    'agenda' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                    'ekstrakurikuler' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                    'unduhan' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    }
                ]);
                $jumlah += $data->pengumuman_count;
                $jumlah += $data->agenda_count;
                $jumlah += $data->ekstrakurikuler_count;
                $jumlah += $data->unduhan_count;

                // Osis
                $data->loadCount([
                    'osis_tentang' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                    'osis_pengurus' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                    'osis_kegiatan' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    }
                ]);
                $jumlah += $data->osis_tentang_count;
                $jumlah += $data->osis_pengurus_count;
                $jumlah += $data->osis_kegiatan_count;

                // Opini
                $data->loadCount([
                    'opini_guru' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    },
                    'opini_siswa' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    }
                ]);
                $jumlah += $data->opini_guru_count;
                $jumlah += $data->opini_siswa_count;

                // Aplikasi

                // Link

                // Menu
                $data->loadCount([
                    'menu' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', '>=', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', '<=', $request->sampai);
                        }
                    }
                ]);
                $jumlah += $data->menu_count;

                return $jumlah;
            })
            ->make(true);
    }
}
