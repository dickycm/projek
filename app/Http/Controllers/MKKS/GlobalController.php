<?php

namespace App\Http\Controllers\MKKS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GlobalController extends Controller
{
    public function ckeditorImage(Request $request)
    {
        if ($request->hasFile('upload')) {
            // ekstensi yang diizinkan
            $allowed_types = ['jpeg', 'jpg', 'png', 'gif', 'bmp', 'jfif'];

            $file = $request->file('upload');
            $ext = $file->getClientOriginalExtension();
            if (in_array($ext, $allowed_types)) {
                // simpan di server
                $upload = $file->store('/editor', 'public');
                \Session::push('images_ckeditor', $upload);

                // ambil nama file
                $filename = pathinfo($upload)['basename'];
                // $filename.'_'.time().'.'.$ext;

                // response
                $ckeditor = $request->CKEditorFuncNum;
                $url = asset('storage/editor/' . $filename);
                $msg = 'Berhasil diupload';
                // response url
                $response = "<script>window.parent.CKEDITOR.tools.callFunction($ckeditor, '$url', '$msg')</script>";

                // set header
                @header('Content-type: text/html; charset=utf-8');
                return $response;
            } else {
                return 'Jenis file tidak diizinkan!';
            }
        }
    }
}
