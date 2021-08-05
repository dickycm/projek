<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TotalTrafikController extends Controller
{
    public function index ()
    {
        return view ('pages.backsite.cms-sekolah.total-trafik.index');
    }

    public function datatable()
    {
        //
    }
}
