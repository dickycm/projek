<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OsisController extends Controller
{
    public function index ()
    {
        return view ('pages.backsite.cms-sekolah.osis.index');
    }

    public function datatable()
    {
        //
    }
}
