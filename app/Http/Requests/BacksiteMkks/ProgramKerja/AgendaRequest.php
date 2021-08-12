<?php

namespace App\Http\Requests\BacksiteMkks\ProgramKerja;

use Illuminate\Foundation\Http\FormRequest;

class AgendaRequest extends FormRequest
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
            case \Route::currentRouteName() == "backsite-mkks.program-kerja.agenda.store":
                $rules['title'] = 'required|max:500';
                $rules['deskripsi'] = 'required';
                $rules['waktu_agenda'] = 'required';
                $rules['type_domain'] = 'required|in:0,1';
                $rules['type'] = 'required|in:0,1,2';
                $rules['type_schedule'] = 'required|in:0,1';
                $rules['status_konten'] = 'sometimes|in:0,1,2';
            break;
            case \Route::currentRouteName() == "backsite-mkks.program-kerja.agenda.moderator":
            case \Route::currentRouteName() == "backsite-mkks.program-kerja.agenda.tayang":
            case \Route::currentRouteName() == "backsite-mkks.program-kerja.agenda.show":
            case \Route::currentRouteName() == "backsite-mkks.program-kerja.agenda.destroy":
            case \Route::currentRouteName() == "backsite-mkks.program-kerja.agenda.datatable-log":
                $rules['id'] = 'required|exists:berita';
            break;
            case \Route::currentRouteName() == "backsite-mkks.program-kerja.agenda.datatable-log":
                $rules['id'] = "required|exists:$db.berita";
                $rules['type'] = "required|in:pending,diterima,ditolak";
            break;
        }

        return $rules;
    }
}
