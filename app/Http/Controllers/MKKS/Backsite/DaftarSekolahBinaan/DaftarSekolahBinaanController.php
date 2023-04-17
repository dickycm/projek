<?php

namespace App\Http\Controllers\MKKS\Backsite\DaftarSekolahBinaan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DaftarSekolahBinaanController extends Controller
{
    public function index(){
        return view('pages.backsite-mkks.daftar-sekolah-binaan.index');
    }
}
