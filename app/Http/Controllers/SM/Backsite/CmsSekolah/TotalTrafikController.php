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
                'log_viewer as viewer_count',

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
            ]);

        return DataTables::of($data)->addIndexColumn()->make(true);
    }
}
