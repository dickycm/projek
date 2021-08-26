<?php

namespace App\Http\Requests\BacksiteMkks\Personal;

use Illuminate\Foundation\Http\FormRequest;

class PersonalRequest extends FormRequest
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
            case \Route::currentRouteName() == "backsite-mkks.cms-sekolah.personal":
                $rules['id'] = "required|exists:$db.organisasi";
            break;
        }

        return $rules;
    }
}
