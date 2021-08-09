<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsSekolahService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class LinkController extends Controller
{
    public function index ()
    {
        return view ('pages.backsite.cms-sekolah.link.index');
    }

    public function datatable(Request $request)
    {
        $data = CmsSekolahService::getDomains($request);

        return DataTables::of($data)->addIndexColumn()->make(true);
    }
}
