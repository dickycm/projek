<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InformasiController extends Controller
{
    public function index ()
    {
        return view ('pages.backsite.cms-sekolah.informasi.index');
    }

    public function datatable()
    {
        //
    }
}
