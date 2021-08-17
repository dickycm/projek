<?php

namespace App\Http\Requests\BacksiteMkks\Konten;

use Illuminate\Foundation\Http\FormRequest;

class VisiMisiRequest extends FormRequest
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
            case \Route::currentRouteName() == "backsite-mkks.konten.visi-misi.store":
            case \Route::currentRouteName() == "backsite-mkks.konten.visi-misi.update":
            case \Route::currentRouteName() == "backsite-mkks.konten.visi-misi.moderator":
            case \Route::currentRouteName() == "backsite-mkks.konten.visi-misi.tayang":
            case \Route::currentRouteName() == "backsite-mkks.konten.visi-misi.show":
            case \Route::currentRouteName() == "backsite-mkks.konten.visi-misi.destroy":
            case \Route::currentRouteName() == "backsite-mkks.konten.visi-misi.datatable-log":
            case \Route::currentRouteName() == "backsite-mkks.konten.visi-misi.publish":
            case \Route::currentRouteName() == "backsite-mkks.konten.visi-misi.datatable-log":
            break;
        }

        return $rules;
    }
}
