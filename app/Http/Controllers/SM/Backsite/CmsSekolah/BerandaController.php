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

    public function datatable()
    {
        $data = CmsSekolahService::getDomains()
            ->withCount([
                'berita',
                'log_viewer as berita_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Berita');
                    });
                    $q->where('konten_id', '!=', 0);
                },
                'log_komentar as berita_komentar_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Berita');
                    });
                },

                'galeri_detail as galeri_count',
                'log_viewer as galeri_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Galeri');
                    });
                    $q->where('konten_id', '!=', 0);
                },
                'log_komentar as galeri_komentar_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Galeri');
                    });
                },

                'video',
                'log_viewer as video_view_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Video');
                    });
                    $q->where('konten_id', '!=', 0);
                },
                'log_komentar as video_komentar_count' => function ($q) {
                    $q->whereHas('menu', function ($qq) {
                        $qq->where('nama_menu', 'Video');
                    });
                }
            ]);

        return DataTables::of($data)->addIndexColumn()->make(true);
    }
}
