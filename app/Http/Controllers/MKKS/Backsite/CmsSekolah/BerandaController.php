<?php

namespace App\Http\Controllers\MKKS\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsMkksService;
use Illuminate\Http\Request;
use App\Models\CMSMkks\Berita as CMSMkksBerita;
use App\Models\CMSMkks\GaleriAlbum as CMSMkksGaleriAlbum;
use App\Models\CMSMkks\Video as CMSMkksVideo;

class BerandaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.backsite-mkks.cms-sekolah.beranda.index');
    }

    public function datatable(Request $request)
    {
        $data = CmsMkksService::getDomains($request)
            ->withCount([
                // berita
                'berita' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },

                // galeri
                'galeri_detail as galeri_count' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },
                
                // video
                'video' => function ($q) use ($request) {
                    if ($request->has('mulai')) {
                        $q->where('dibuat_tgl', '>=', $request->mulai);
                    }
                    if ($request->has('sampai')) {
                        $q->where('dibuat_tgl', '<=', $request->sampai);
                    }
                },

                // anggota sekolah
                'anggota_sekolah',
            ]);

        $dTable = DataTables()::of($data)
            ->addIndexColumn()
            ->addColumn('anggota_sekolah_count', function($data) use ($request) {
                $btn = '<a href="#" class="btn-anggota" data-id="'.$data->id.'">'.$data->anggota_sekolah_count.'</a>';
                return $btn;
            })
            ->addColumn('berita_link_count', function($data) use ($request) {
                $btn = '<a href="#" class="btn-konten" data-type="berita" data-domain="'.$data->domain.'" data-id="'.$data->id.'">'.$data->berita_count.'</a>';
                return $btn;
            })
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
            ->addColumn('galeri_link_count', function($data) use ($request) {
                $btn = '<a href="#" class="btn-konten" data-type="galeri" data-domain="'.$data->domain.'" data-id="'.$data->id.'">'.$data->galeri_count.'</a>';
                return $btn;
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
            ->addColumn('video_link_count', function($data) use ($request) {
                $btn = '<a href="#" class="btn-konten" data-type="video" data-domain="'.$data->domain.'" data-id="'.$data->id.'">'.$data->video_count.'</a>';
                return $btn;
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
            ->rawColumns(['anggota_sekolah_count', 'berita_link_count', 'galeri_link_count', 'video_link_count'])
            ->make(true);

        return $dTable;
    }

    public function datatableKonten(Request $request)
    {
        $id = $request->id;
        $domain = $request->domain;
        $type = $request->type;

        if ($type == "berita") 
            $data = CMSMkksBerita::where('domain_id', $id);
        if ($type == "galeri") 
            $data = CMSMkksGaleriAlbum::where('domain_id', $id);
        if ($type == "video") 
            $data = CMSMkksVideo::where('domain_id', $id);

        $data = $data->withCount([
            'log_viewer' => function ($q) use ($request) {
                if ($request->has('mulai')) {
                    $q->where('dibuat_tgl', '>=', $request->mulai);
                }
                if ($request->has('sampai')) {
                    $q->where('dibuat_tgl', '<=', $request->sampai);
                }
            },

            'log_komentar' => function ($q) use ($request) {
                if ($request->has('mulai')) {
                    $q->where('dibuat_tgl', '>=', $request->mulai);
                }
                if ($request->has('sampai')) {
                    $q->where('dibuat_tgl', '<=', $request->sampai);
                }
            },
        ]);

        $dTable = DataTables()::of($data)
            ->addIndexColumn()
            ->addColumn('judul', function($data) use ($domain, $type) {
                $btn = '<a target="_blank" href="http://'.$domain.'/'.$type.'/'.$data->slug.'" >'.$data->judul.'</a>';
                return $btn;
            })
            ->rawColumns(['judul'])
            ->make(true);

        return $dTable;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
