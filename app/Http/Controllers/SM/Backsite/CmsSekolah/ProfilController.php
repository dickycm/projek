<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsSekolahService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProfilController extends Controller
{
    public function index ()
    {
        return view ('pages.backsite.cms-sekolah.profil.index');
    }

    public function datatable(Request $request)
    {
        $data = CmsSekolahService::getDomains($request)
        ->withCount([
            'tentang_sekolah as tentang_sekolah_count',
            'log_viewer as tentang_sekolah_view_count' => function ($q) {
                $q->whereHas('menu', function($menu){
                    $menu->where('nama_menu', 'Tentang Sekolah');
                });
                $q->where('konten_id', '!=', 0);
            },
            'visi_misi as visi_misi_count',
            'log_viewer as visi_misi_view_count' => function($q){
                $q->whereHas('menu', function($menu){
                    $menu->where('nama_menu', 'Visi dan Misi');
                });
                $q->where('konten_id', '!=', 0);
            },
            'kepsek as kepsek_count',
            'log_viewer as kepsek_view_count' => function($q){
                $q->whereHas('menu', function($menu){
                    $menu->where('nama_menu', 'Kepala Sekolah');
                });
                $q->where('konten_id', '!=', 0);
            },
            'prestasi as prestasi_count',
            'log_komentar as prestasi_komentar_count' => function($q){
                $q->whereHas('menu', function($menu){
                    $menu->where('nama_menu', 'Prestasi Sekolah');
                });
            },
            'log_viewer as prestasi_view_count' => function($q){
                $q->whereHas('menu', function($menu){
                    $menu->where('nama_menu', 'Prestasi Sekolah');
                });
                $q->where('konten_id', '!=', 0);
            },
            'jurusan as peminatan_count',
            'log_komentar as peminatan_komentar_count' => function($q){
                $q->whereHas('menu', function($menu){
                    $menu->where('nama_menu', 'Jurusan');
                });
            },
            'log_viewer as peminatan_view_count' => function($q){
                $q->whereHas('menu', function($menu){
                    $menu->where('nama_menu', 'Jurusan');
                });
                $q->where('konten_id', '!=', 0);
            }]);
        return DataTables::of($data)->addIndexColumn()->make(true);
    }
}
