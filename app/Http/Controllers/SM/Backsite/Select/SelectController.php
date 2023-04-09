<?php

namespace App\Http\Controllers\SM\Backsite\Select;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SelectController extends Controller
{
    public function kabKota(Request $request){

        $data = Http::get('https://umapi.schoolmedia.id/api/publik/v1/wilayah/kota?kode_provinsi=' . $request->id);
        return $data;
    }

    public function kecamatan(Request $request){

        $data = Http::get('https://umapi.schoolmedia.id/api/v1/referensi/wilayah/kecamatan?negara_id=1&menu=false&kota_id=' . $request->id);
        return $data;
    }

    public function desaKel(Request $request){

        $data = Http::get('https://umapi.schoolmedia.id/api/v1/referensi/wilayah/kelurahan?negara_id=1&menu=false&kecamatan_id=' . $request->id);
        return $data;
    }
}
