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
                $rules['visi'] = 'required';
                $rules['misi'] = 'required';
                $rules['type_domain'] = 'required|in:0,1';
                $rules['type'] = 'required|in:0,1,2';
                $rules['type_schedule'] = 'required|in:0,1';
                $rules['status_konten'] = 'sometimes|in:0,1,2';
            break;
            case \Route::currentRouteName() == "backsite-mkks.konten.visi-misi.update":
                $rules['id'] = "required|exists:$db.visi_misi";
                $rules['visi'] = 'required';
                $rules['misi'] = 'required';
                $rules['type_domain'] = 'required|in:0,1';
                $rules['type'] = 'required|in:0,1,2';
                $rules['type_schedule'] = 'required|in:0,1';
                $rules['status_konten'] = 'sometimes|in:0,1,2';
            break;
            case \Route::currentRouteName() == "backsite-mkks.konten.visi-misi.moderator":
            case \Route::currentRouteName() == "backsite-mkks.konten.visi-misi.tayang":
            case \Route::currentRouteName() == "backsite-mkks.konten.visi-misi.show":
            case \Route::currentRouteName() == "backsite-mkks.konten.visi-misi.destroy":
            case \Route::currentRouteName() == "backsite-mkks.konten.visi-misi.datatable-log":
            case \Route::currentRouteName() == "backsite-mkks.konten.visi-misi.publish":
                $rules['id'] = "required|exists:$db.visi_misi";
            break;
            case \Route::currentRouteName() == "backsite-mkks.konten.visi-misi.datatable-log":
                $rules['id'] = "required|exists:$db.visi_misi";
                $rules['type'] = "required|in:pending,diterima,ditolak";
            break;
        }

        return $rules;
    }
}
