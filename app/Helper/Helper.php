<?php

namespace App\Helper;

use Illuminate\Support\Facades\DB;
use App\Models\Content\KontenBlas;
use Illuminate\Support\Facades\Auth;

class  Helper
{
    public static function blas($domain, $konten_id, $jenis_konten)
    {

        foreach ($domain as $key => $value) {
            $data[] = ['domain_id' => $value, 'konten_id' => $konten_id, 'konten' => $jenis_konten, 'dibuat_oleh' => Auth::user()->id, 'dibuat_tgl' => date('d-m-yyy h:s:i')];
        }
        KontenBlas::insert($data);
    }
}
