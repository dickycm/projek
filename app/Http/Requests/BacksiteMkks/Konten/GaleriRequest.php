<?php

namespace App\Http\Requests\BacksiteMkks\Konten;

use Illuminate\Foundation\Http\FormRequest;

class GaleriRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [];
        $uri = $this->route()->uri;
        switch (true) {
            case \Route::currentRouteName() == "backsite-mkks.konten.berita.store":
                $rules['judul'] = 'required';
                $rules['deskripsi'] = 'required';
                $rules['foto.*.judul'] = 'required';
                $rules['foto.*.deskripsi'] = 'required';
                $rules['foto.*.file'] = 'required|mimes:jpeg,jpg,gif,bmp,png';
                $rules['cover'] = 'required';
                $rules['status'] = 'sometimes|in:0,1,2';
            break;
            case \Route::currentRouteName() == "backsite-mkks.konten.berita.update":
                $rules['judul'] = 'required';
                $rules['deskripsi'] = 'required';
            break;
            case \Route::currentRouteName() == "backsite-mkks.konten.berita.moderator":
            case \Route::currentRouteName() == "backsite-mkks.konten.berita.edit":
                $rules['id'] = 'required|exists:galeri';
            break;
            case \Route::currentRouteName() == "backsite-mkks.konten.berita.tayang":
            case \Route::currentRouteName() == "backsite-mkks.konten.berita.show":
            case \Route::currentRouteName() == "backsite-mkks.konten.berita.destroy":
                $rules['id'] = 'required|exists:galeri';
            break;
        }

        return $rules;
    }
}
