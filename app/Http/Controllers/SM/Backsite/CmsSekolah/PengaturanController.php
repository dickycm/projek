<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsSekolahService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PengaturanController extends Controller
{
    public function index ()
    {
        return view ('pages.backsite.cms-sekolah.pengaturan.index');
    }

    public function datatable(Request $request)
    {
        $data = CmsSekolahService::getDomains($request)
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
            ]);

        return DataTables::of($data)->addIndexColumn()->make(true);
    }
}
