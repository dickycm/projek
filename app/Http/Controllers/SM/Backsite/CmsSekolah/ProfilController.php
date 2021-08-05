<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index ()
    {
        return view ('pages.backsite.cms-sekolah.profil.index');
    }

    public function datatable()
    {
        //
    }
}
