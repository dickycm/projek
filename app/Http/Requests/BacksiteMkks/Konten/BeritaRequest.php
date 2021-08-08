<?php

namespace App\Http\Requests\BacksiteMkks\Konten;

use Illuminate\Foundation\Http\FormRequest;

class BeritaRequest extends FormRequest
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
                $rules['title'] = 'required|max:500';
                $rules['deskripsi'] = 'required';
                $rules['type_domain'] = 'required|in:0,1';
                $rules['type'] = 'required|in:0,1,2';
                $rules['type_schedule'] = 'required|in:0,1';
                $rules['status_konten'] = 'sometimes|in:0,1,2';
            break;
            case \Route::currentRouteName() == "backsite-mkks.konten.berita.moderator":
            case \Route::currentRouteName() == "backsite-mkks.konten.berita.tayang":
            case \Route::currentRouteName() == "backsite-mkks.konten.berita.show":
            case \Route::currentRouteName() == "backsite-mkks.konten.berita.destroy":
                $rules['id'] = 'required|exists:berita';
            break;
        }

        return $rules;
    }
}
