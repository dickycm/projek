<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use App\Services\CmsSekolahService;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ExportCms implements FromView
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function __construct($status){
        $this->request = $status;
    }

   

     public function view(): View
    {
            $request = $this->request;





       if ($request->status == 'aplikasi') {
        
       

        $model = CmsSekolahService::getDomains($this->request)
            ->withCount([
                'log_viewer as schoolmedia_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Schoolmedia');
                    });


                   
                    if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }

                },
                'log_viewer as event_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Event');
                    });
                    // if ($request->has('mulai')) {
                    //     $q->where('dibuat_tgl', $request->mulai);
                    // }
                    // if ($request->has('sampai')) {
                    //     $q->where('dibuat_tgl', $request->sampai);
                    // }
                     if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as ja_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'JA');
                    });
                    // if ($request->has('mulai')) {
                    //     $q->where('dibuat_tgl', $request->mulai);
                    // }
                    // if ($request->has('sampai')) {
                    //     $q->where('dibuat_tgl', $request->sampai);
                    // }
                     if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as video_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Video');
                    });
                    // if ($request->has('mulai')) {
                    //     $q->where('dibuat_tgl', $request->mulai);
                    // }
                    // if ($request->has('sampai')) {
                    //     $q->where('dibuat_tgl', $request->sampai);
                    // }
                     if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as mau_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'MAU');
                    });
                    // if ($request->has('mulai')) {
                    //     $q->where('dibuat_tgl', $request->mulai);
                    // }
                    // if ($request->has('sampai')) {
                    //     $q->where('dibuat_tgl', $request->sampai);
                    // }
                     if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as ujian_luring_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Ujian Luring');
                    });
                    // if ($request->has('mulai')) {
                    //     $q->where('dibuat_tgl', $request->mulai);
                    // }
                    // if ($request->has('sampai')) {
                    //     $q->where('dibuat_tgl', $request->sampai);
                    // }
                     if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as tes_online_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Test Online');
                    });
                //     if ($request->has('mulai')) {
                //         $q->where('dibuat_tgl', $request->mulai);
                //     }
                //     if ($request->has('sampai')) {
                //         $q->where('dibuat_tgl', $request->sampai);
                    // }
                     if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as try_out_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Try Out');
                    });
                    // if ($request->has('mulai')) {
                    //     $q->where('dibuat_tgl', $request->mulai);
                    // }
                    // if ($request->has('sampai')) {
                    //     $q->where('dibuat_tgl', $request->sampai);
                    // }
                     if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as materi_belajar_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Materi Belajar');
                    });
                    // if ($request->has('mulai')) {
                    //     $q->where('dibuat_tgl', $request->mulai);
                    // }
                    // if ($request->has('sampai')) {
                    //     $q->where('dibuat_tgl', $request->sampai);
                    // }
                     if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as materi_belajar_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Materi Belajar');
                    });
                    // if ($request->has('mulai')) {
                    //     $q->where('dibuat_tgl', $request->mulai);
                    // }
                    // if ($request->has('sampai')) {
                    //     $q->where('dibuat_tgl', $request->sampai);
                    // }
                     if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as tes_bakat_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Tes Bakat');
                    });
                    // if ($request->has('mulai')) {
                    //     $q->where('dibuat_tgl', $request->mulai);
                    // }
                    // if ($request->has('sampai')) {
                    //     $q->where('dibuat_tgl', $request->sampai);
                    // }
                     if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as biz_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Biz');
                    });
                    // if ($request->has('mulai')) {
                    //     $q->where('dibuat_tgl', $request->mulai);
                    // }
                    // if ($request->has('sampai')) {
                    //     $q->where('dibuat_tgl', $request->sampai);
                    // }
                     if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as scoin_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Scoin');
                    });
                    // if ($request->has('mulai')) {
                    //     $q->where('dibuat_tgl', $request->mulai);
                    // }
                    // if ($request->has('sampai')) {
                    //     $q->where('dibuat_tgl', $request->sampai);
                    // }
                     if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as news_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'News');
                    });
                    // if ($request->has('mulai')) {
                    //     $q->where('dibuat_tgl', $request->mulai);
                    // }
                    // if ($request->has('sampai')) {
                    //     $q->where('dibuat_tgl', $request->sampai);
                    // }
                     if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as pitakon_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Pitakon');
                    });
                    // if ($request->has('mulai')) {
                    //     $q->where('dibuat_tgl', $request->mulai);
                    // }
                    // if ($request->has('sampai')) {
                    //     $q->where('dibuat_tgl', $request->sampai);
                    // }
                     if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as kuesioner_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Kuesioner');
                        $qq->orWhere('nama_menu', 'Kuisioner');
                    });
                    // if ($request->has('mulai')) {
                    //     $q->where('dibuat_tgl', $request->mulai);
                    // }
                    // if ($request->has('sampai')) {
                    //     $q->where('dibuat_tgl', $request->sampai);
                    // }
                     if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as kuesioner_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Kuesioner');
                        $qq->orWhere('nama_menu', 'Kuisioner');
                    });
                    // if ($request->has('mulai')) {
                    //     $q->where('dibuat_tgl', $request->mulai);
                    // }
                    // if ($request->has('sampai')) {
                    //     $q->where('dibuat_tgl', $request->sampai);
                    // }
                     if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as ppdb_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'PPDB');
                    });
                    // if ($request->has('mulai')) {
                    //     $q->where('dibuat_tgl', $request->mulai);
                    // }
                    // if ($request->has('sampai')) {
                    //     $q->where('dibuat_tgl', $request->sampai);
                    // }
                    if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                }
            ])->get();

        }

        if ($request->status == 'beranda') {
            $model = CmsSekolahService::getDomains($request)
            ->withCount([
                'berita' => function ($q) use ($request) {
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as berita_view_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Berita');
                    });
                    $q->where('konten_id', '!=', 0);
                   if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_komentar as berita_komentar_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Berita');
                    });
                   if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },

                'galeri_detail as galeri_count' => function ($q) use ($request) {
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as galeri_view_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Galeri');
                    });
                    $q->where('konten_id', '!=', 0);
                   if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_komentar as galeri_komentar_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Galeri');
                    });
                   if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },

                'video' => function ($q) use ($request) {
                   if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as video_view_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Video');
                    });
                    $q->where('konten_id', '!=', 0);
                   if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_komentar as video_komentar_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Video');
                    });
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
            ])->get();

       
        }

        if ($request->status == 'data') {
            $model = CmsSekolahService::getDomains($request)
            ->withCount([
                'sarpras' => function ($q) use ($request) {
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as sarpras_view_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Sarpras');
                    });
                   if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as guru_view_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Guru');
                    });
                    $q->where('konten_id', 0);
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as guru_klik_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Guru');
                    });
                    $q->where('konten_id', '!=', 0);
                   if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as siswa_view_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) use ($request) {
                        $qq->where('nama_menu', 'Siswa');
                    });
                   if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as siswa_klik_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Siswa');
                    });
                    $q->where('konten_id', '!=', 0);
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as lainnya_view_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) use ($request) {
                        $qq->where('nama_menu', 'Lainnya');
                    });
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as lainnya_klik_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Lainnya');
                    });
                    $q->where('konten_id', '!=', 0);
                   if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                }
            ])->get();
        }

    if ($request->status == 'informasi') {
        $model = CmsSekolahService::getDomains($request)
            ->withCount([
                'pengumuman' => function ($q) use ($request) {
                     if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as pengumuman_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Pengumuman');
                    });
                    $q->where('konten_id', '!=', 0);
                },
                'log_komentar as pengumuman_komentar_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Pengumuman');
                    });
                },

                'agenda' => function ($q) use ($request) {
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as agenda_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Agenda Kegiatan');
                    });
                    $q->where('konten_id', '!=', 0);
                },
                'log_komentar as agenda_komentar_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Agenda Kegiatan');
                    });
                },

                'log_viewer as jadwal_pelajaran_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Jadwal Pelajaran');
                    });
                },

                'log_viewer as jadwal_ujian_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Jadwal Ujian');
                    });
                },

                'ekstrakurikuler' => function ($q) use ($request) {
                     if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as ekstrakurikuler_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Ekstrakurikuler');
                    });
                    $q->where('konten_id', '!=', 0);
                },
                'log_komentar as ekstrakurikuler_komentar_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Ekstrakurikuler');
                    });
                },

                'unduhan' => function ($q) use ($request) {
                     if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as unduhan_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Unduhan');
                    });
                }
            ])->get();



    }   

    if ($request->status == 'link') {
        $model =  CmsSekolahService::getDomains($request)
            ->withCount([
                'menu as link_baku_count' => function ($q) use ($request) {
                    $q->whereHas('parent', function ($qq) {
                        $qq->where('nama_menu', 'Link');
                    });
                    $q->where('default', 1);
                    if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as link_baku_klik' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->whereHas('parent', function ($qqq) {
                            $qqq->where('nama_menu', 'Link');
                        });
                        $qq->where('default', 0);
                    });
                    $q->where('konten_id', '!=', 0);
                   if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'menu as link_tambahan_count' => function ($q) use ($request) {
                    $q->whereHas('parent', function ($qq) {
                        $qq->where('nama_menu', 'Link');
                    });
                    $q->where('default', 0);
                   if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as link_tambahan_klik' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->whereHas('parent', function ($qqq) {
                            $qqq->where('nama_menu', 'Link');
                        });
                        $qq->where('default', 1);
                    });
                    $q->where('konten_id', '!=', 0);
                    if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'kustom_konten as menu_post_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('jenis', 0);
                    });
                    if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as menu_post_view_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('default', 0);
                    });
                    if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_komentar as menu_post_komentar_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('default', 0);
                    });
                    if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'kustom_konten as menu_page_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('jenis', 1);
                    });
                    if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                },
                'log_viewer as menu_page_view_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('default', 1);
                    });
                    if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
                }
            ])->take(10)->get();
    }

        if ($request->status == 'opini') {
           $model = CmsSekolahService::getDomains($request)
            ->withCount([
                'opini_guru' => function ($q) use ($request) {
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_komentar as opini_guru_komentar_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('slug', 'opini-guru');
                    });
                },
                'log_viewer as opini_guru_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('slug', 'opini-guru');
                    });
                    $q->where('konten_id', '!=', 0);
                },

                'opini_siswa' => function ($q) use ($request) {
                     if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_komentar as opini_siswa_komentar_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('slug', 'opini-siswa');
                    });
                },
                'log_viewer as opini_siswa_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('slug', 'opini-siswa');
                    });
                    $q->where('konten_id', '!=', 0);
                },
            ])->get();


        }

        if ($request->status == 'osis') {
            $model = CmsSekolahService::getDomains($request)
            ->withCount([
                'osis_tentang' => function ($q) use ($request) {
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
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
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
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
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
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
            ])->get();
        }

        if ($request->status == 'pengaturan') {
            $model = CmsSekolahService::getDomains($request)
            ->withCount([
                'menu' => function ($menu) {
                    $menu->where('tayang', 1);
                },
                'slide_detail as slide_count',
                'log_viewer as slide_view_count' => function ($q) {
                    $q->whereHas('menu', function ($menu) {
                        $menu->where('nama_menu', 'Beranda');
                    });
                },
                'users as user_admin_count' => function ($q) {
                    $q->where('group_code', 'NI');
                },
                'users as user_operator_count' => function ($q) {
                    $q->where('group_code', '!=', 'NI');
                }
            ])->with([
                'template.mTemplate:id,nama,main_color,second_color'
            ])->get();




        }

        if ($request->status == 'profil') {
            $model = CmsSekolahService::getDomains($request)
            ->withCount([
                'tentang_sekolah as tentang_sekolah_count' => function ($q) use ($request) {
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as tentang_sekolah_view_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($menu) {
                        $menu->where('nama_menu', 'Tentang Sekolah');
                    });
                    $q->where('konten_id', '!=', 0);
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'visi_misi as visi_misi_count' => function ($q) use ($request) {
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as visi_misi_view_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($menu) {
                        $menu->where('nama_menu', 'Visi dan Misi');
                    });
                    $q->where('konten_id', '!=', 0);
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'kepsek as kepsek_count' => function ($q) use ($request) {
                   if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as kepsek_view_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($menu) {
                        $menu->where('nama_menu', 'Kepala Sekolah');
                    });
                    $q->where('konten_id', '!=', 0);
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'prestasi as prestasi_count' => function ($q) use ($request) {
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_komentar as prestasi_komentar_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($menu) {
                        $menu->where('nama_menu', 'Prestasi Sekolah');
                    });
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as prestasi_view_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($menu) {
                        $menu->where('nama_menu', 'Prestasi Sekolah');
                    });
                    $q->where('konten_id', '!=', 0);
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'jurusan as peminatan_count' => function ($q) use ($request) {
                   if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_komentar as peminatan_komentar_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($menu) {
                        $menu->where('nama_menu', 'Jurusan');
                    });
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                'log_viewer as peminatan_view_count' => function ($q) use ($request) {
                    $q->whereHas('menu', function ($menu) {
                        $menu->where('nama_menu', 'Jurusan');
                    });
                    $q->where('konten_id', '!=', 0);
                    if ($request->mulai) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->sampai) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                }
            ])->get();
        }

        if ($request->status == 'tefa') {
           
           $model = CmsSekolahService::getDomains($request, [
            'm_domain.jenjang' => 'SMK/MAK'
        ])->withCount([
            'tefa_kompetensi_keahlian as kompetensi_keahlian_count' => function ($q) use ($request) {
                if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
            },
            'log_viewer as kompetensi_keahlian_view_count' => function ($q) use ($request) {
                $q->whereHas('menu', function ($qq) {
                    $qq->where('nama_menu', 'Kompetensi Keahlian');
                });
                if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
            },
            'tefa_guru as guru_count' => function ($q) use ($request) {
                if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
            },
            'log_viewer as guru_view_count' => function ($q) use ($request) {
                $q->whereHas('menu', function ($qq) {
                    $qq->where('slug', 'tefa_guru');
                });
                if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
            },
            'tefa_mitra as dudi_count' => function ($q) use ($request) {
                if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
            },
            'log_viewer as dudi_view_count' => function ($q) use ($request) {
                $q->whereHas('menu', function ($qq) {
                    $qq->where('slug', 'du-di');
                });
                if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
            },
            'log_viewer as jobsheet_view_count' => function ($q) use ($request) {
                $q->whereHas('menu', function ($qq) {
                    $qq->where('slug', 'jobsheet');
                });
                if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
            },
            'log_viewer as jadwal_blok_view_count' => function ($q) use ($request) {
                $q->whereHas('menu', function ($qq) {
                    $qq->where('slug', 'jadwal-blok');
                });
                if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
            },
            'tefa_produk_detail as produk_count' => function ($q) use ($request) {
                if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
            },
            'log_viewer as produk_view_count' => function ($q) use ($request) {
                $q->whereHas('menu', function ($qq) {
                    $qq->where('slug', 'produk');
                });
                if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
            },
            'log_viewer as sertifikasi_view_count' => function ($q) use ($request) {
                $q->whereHas('menu', function ($qq) {
                    $qq->where('slug', 'sertifikasi');
                });
               if ($request->mulai) {

                        $q->where('dibuat_tgl', $request->mulai);
                    }

                    if ($request->sampai) {
                        $q->where('dibuat_tgl', $request->sampai);
                    }
            }
        ])->get();
        }





        $statusexport = $request->status;

       

        return view('export', compact('model', 'statusexport'));

    }

     // public function map($model): array
	    // {
     //       // $model->DT_RowIndex,
     //       // $model->negara,
     //       // $model->kab_kota,
     //       // $model->kecamatan,
     //       // $model->desa_kel,
     //       // $model->jenjang,
     //       // $model->npsn,
     //       // $model->m_user->nama,
     //       // $model->schoolmedia_count,
     //       // $model->event_count,
     //       // $model->ja_count,
     //       // $model->video_count,
     //       // $model->mau_count,
     //       // $model->ujian_luring_count,
     //       // $model->tes_online_count,
     //       // $model->try_out_count,
     //       // $model->materi_belajar_count,
     //       // $model->tes_bakat_count,
     //       // $model->biz_count,
     //       // $model->scoin_count,
     //       // $model->pitakon_count,
     //       // $model->kuesioner_count,
     //       // $model->ppdb_count,


            
	    //     return [
	    //        $model->DT_RowIndex,
     //           $model->negara,
     //           $model->kab_kota,
     //           $model->kecamatan,
     //           $model->desa_kel,
     //           $model->jenjang,
     //           $model->npsn,
     //           $model->m_user->nama,
     //           $model->schoolmedia_count,
     //           $model->event_count,
     //           $model->ja_count,
     //           $model->video_count,
     //           $model->mau_count,
     //           $model->ujian_luring_count,
     //           $model->tes_online_count,
     //           $model->try_out_count,
     //           $model->materi_belajar_count,
     //           $model->tes_bakat_count,
     //           $model->biz_count,
     //           $model->scoin_count,
     //           $model->pitakon_count,
     //           $model->kuesioner_count,
     //           $model->ppdb_count
	    //     ];
	    // }

	 // public function headings(): array
  //   {
  //       return [
  //         	'id'
  //       ];
  //   }

}
