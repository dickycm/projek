<?php

namespace App\Http\Requests\Setting\contentPoints;

use App\Models\Setting\ContentPoints;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class UpdateContentPointRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        abort_if(Gate::denies('content_point_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'point'    => [
                'required', 'string', 'max:255',
            ],
            'information'    => [
                'required', 'string', 'max:255',
            ],
        ];
    }
}
