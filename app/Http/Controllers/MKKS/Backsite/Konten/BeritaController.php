<?php

namespace App\Http\Controllers\MKKS\Backsite\Konten;

use App\Http\Controllers\Controller;
use App\Http\Requests\BacksiteMkks\Konten\BeritaRequest;
use App\Models\Mkks\Berita;

class BeritaController extends Controller
{
    public function index()
    {
        return view('pages.backsite-mkks.konten.berita.index');
    }

    public function datatable()
    {
        
    }

    public function create()
    {
        return view('pages.backsite-mkks.konten.berita.create');
    }

    public function store(BeritaRequest $request)
    {
    }
}
