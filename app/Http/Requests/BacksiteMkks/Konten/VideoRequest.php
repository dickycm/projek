<?php

namespace App\Http\Requests\BacksiteMkks\Konten;

use Illuminate\Foundation\Http\FormRequest;

class VideoRequest extends FormRequest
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
    
        switch (true) {
            case \Route::currentRouteName() == "backsite-mkks.konten.video.store":
                $rules['title'] = 'required|max:500';
                $rules['deskripsi'] = 'required';
                $rules['type_domain'] = 'required|in:0,1';
                $rules['type'] = 'required|in:0,1,2';
                $rules['type_schedule'] = 'required|in:0,1';
                $rules['video'] = 'required|mimes:mp4,ogx,oga,ogv,ogg,webm';
                $rules['jadwal_tayang'] = 'required_if:type_schedule,==,1';
                $rules['status_konten'] = 'sometimes|in:0,1,2';
            break;
            case \Route::currentRouteName() == "backsite-mkks.konten.video.update":
                $rules['title'] = 'required|max:500';
                $rules['deskripsi'] = 'required';
                $rules['type_domain'] = 'required|in:0,1';
                $rules['type'] = 'required|in:0,1,2';
                $rules['type_schedule'] = 'required|in:0,1';
                $rules['video'] = 'sometimes|mimes:mp4,ogx,oga,ogv,ogg,webm';
                $rules['jadwal_tayang'] = 'required_if:type_schedule,==,1';
                $rules['status_konten'] = 'sometimes|in:0,1,2';
            break;
            case \Route::currentRouteName() == "backsite-mkks.konten.video.moderator":
            case \Route::currentRouteName() == "backsite-mkks.konten.video.tayang":
            case \Route::currentRouteName() == "backsite-mkks.konten.video.show":
            case \Route::currentRouteName() == "backsite-mkks.konten.video.destroy":
            case \Route::currentRouteName() == "backsite-mkks.konten.video.publish":
                $rules['id'] = "required|exists:$db.video";
            break;
            case \Route::currentRouteName() == "backsite-mkks.konten.video.datatable-log":
                $rules['id'] = "required|exists:$db.video";
                $rules['type'] = "required|in:pending,diterima,ditolak";
            break;
        }

        return $rules;
    }
}
