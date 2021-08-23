<?php

namespace App\Http\Requests\BacksiteMkks\Konten;

use Illuminate\Foundation\Http\FormRequest;

class ArtikelRequest extends FormRequest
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
        $db = env('DB_CONNECTION_MKKS');
        $uri = $this->route()->uri;
        switch (true) {
            case \Route::currentRouteName() == "backsite-mkks.konten.artikel.store":
                $rules['title'] = 'required|max:500';
                $rules['deskripsi'] = 'required';
                $rules['type_domain'] = 'required|in:0,1';
                $rules['type'] = 'required|in:0,1,2';
                $rules['type_schedule'] = 'required|in:0,1';
                $rules['status_konten'] = 'sometimes|in:0,1,2';
            break;
            case \Route::currentRouteName() == "backsite-mkks.konten.artikel.update":
                $rules['id'] = "required|exists:$db.artikel";
                $rules['title'] = 'required|max:500';
                $rules['deskripsi'] = 'required';
                $rules['type_domain'] = 'required|in:0,1';
                $rules['type'] = 'required|in:0,1,2';
                $rules['type_schedule'] = 'required|in:0,1';
                $rules['status_konten'] = 'sometimes|in:0,1,2';
            break;
            case \Route::currentRouteName() == "backsite-mkks.konten.artikel.moderator":
            case \Route::currentRouteName() == "backsite-mkks.konten.artikel.tayang":
            case \Route::currentRouteName() == "backsite-mkks.konten.artikel.show":
            case \Route::currentRouteName() == "backsite-mkks.konten.artikel.destroy":
            case \Route::currentRouteName() == "backsite-mkks.konten.artikel.datatable-log":
            case \Route::currentRouteName() == "backsite-mkks.konten.artikel.publish":
                $rules['id'] = "required|exists:$db.artikel";
            break;
            case \Route::currentRouteName() == "backsite-mkks.konten.artikel.datatable-log":
                $rules['id'] = "required|exists:$db.artikel";
                $rules['type'] = "required|in:pending,diterima,ditolak";
            break;
        }

        return $rules;
    }
}
