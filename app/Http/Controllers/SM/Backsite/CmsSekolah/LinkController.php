<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsSekolahService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class LinkController extends Controller
{
    public function index()
    {
        return view('pages.backsite.cms-sekolah.link.index');
    }

    public function datatable(Request $request)
    {
        $data = CmsSekolahService::getDomains($request);

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('link_baku_count', function ($data) use ($request) {
                $data->loadCount([
                    'menu as link_baku_count' => function ($q) use ($request) {
                        $q->whereHas('parent', function ($qq) {
                            $qq->where('nama_menu', 'Link');
                        });
                        $q->where('default', 1);
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->link_baku_count;
            })
            ->addColumn('link_baku_klik', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as link_baku_klik' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->whereHas('parent', function ($qqq) {
                                $qqq->where('nama_menu', 'Link');
                            });
                            $qq->where('default', 0);
                        });
                        $q->where('konten_id', '!=', 0);
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->link_baku_klik;
            })
            ->addColumn('link_tambahan_count', function ($data) use ($request) {
                $data->loadCount([
                    'menu as link_tambahan_count' => function ($q) use ($request) {
                        $q->whereHas('parent', function ($qq) {
                            $qq->where('nama_menu', 'Link');
                        });
                        $q->where('default', 0);
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->link_tambahan_count;
            })
            ->addColumn('link_tambahan_klik', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as link_tambahan_klik' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->whereHas('parent', function ($qqq) {
                                $qqq->where('nama_menu', 'Link');
                            });
                            $qq->where('default', 1);
                        });
                        $q->where('konten_id', '!=', 0);
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->link_tambahan_klik;
            })
            ->addColumn('menu_post_count', function ($data) use ($request) {
                $data->loadCount([
                    'kustom_konten as menu_post_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('jenis', 0);
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->menu_post_count;
            })
            ->addColumn('menu_post_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as menu_post_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('default', 0);
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->menu_post_view_count;
            })
            ->addColumn('menu_post_komentar_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_komentar as menu_post_komentar_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('default', 0);
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->menu_post_komentar_count;
            })
            ->addColumn('menu_page_count', function ($data) use ($request) {
                $data->loadCount([
                    'kustom_konten as menu_page_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('jenis', 1);
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->menu_page_count;
            })
            ->addColumn('menu_page_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as menu_page_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('default', 1);
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->menu_page_view_count;
            })
            ->make(true);
    }
}
