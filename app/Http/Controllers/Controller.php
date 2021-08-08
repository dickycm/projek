<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Storage;
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    
    public function iterateImage($editor)
    {
        $dom = new \DomDocument();
        @$dom->loadHtml($editor, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        $images = $dom->getElementsByTagName('img');
        $arrImages = [];
        foreach ($images as $k => $img) {
            $data = $img->getAttribute('src');
            // $arrImages[] = $image_name;
            $arrImages[] = explode("/", explode("/", $data)[count(explode("/", $data))-1])[0];
        }

        $ret = $arrImages;
        return $ret;
    }

    public function clearImage($imagePost = [], $id = '', $model, $isDelete = false)
    {
        $dbImages = $model->find($id)->images;
        if (!empty($imagePost)) {
            if (!empty($dbImages)) {
                $dbImages = explode(",", $dbImages);
                if ($isDelete) {
                    foreach ($imagePost as $key => $file) {
                        if (is_file(storage_path("app/public/" . $file)))
                            Storage::disk('public')->delete($file);
                    }
                } else {
                    $excludes = array_values(array_diff($dbImages, $imagePost));
                    foreach ($excludes as $key => $file) {
                        if (is_file(storage_path("app/public/" . $file)))
                            Storage::disk('public')->delete($file);
                    }
                }
            }

            return true;
        }
    }
}
