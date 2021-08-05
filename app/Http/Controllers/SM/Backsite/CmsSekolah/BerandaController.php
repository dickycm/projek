<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index ()
    {
        return view ('pages.backsite.cms-sekolah.beranda.index');
    }

    public function datatable()
    {
        //
    }
}
