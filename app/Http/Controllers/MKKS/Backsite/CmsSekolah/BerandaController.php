<?php

namespace App\Http\Controllers\MKKS\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsMkksService;
use Illuminate\Http\Request;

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
        ])
        ;

        $dTable = DataTables()::of($data)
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
