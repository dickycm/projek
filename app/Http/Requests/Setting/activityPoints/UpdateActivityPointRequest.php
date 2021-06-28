<?php

namespace App\Http\Requests\Setting\activityPoints;

use App\Models\Setting\ActivityPoints;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class UpdateActivityPointRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        abort_if(Gate::denies('activity_point_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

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
            'type'    => [
                'required', 'string', 'max:255',
            ],
            'unit'    => [
                'required', 'string', 'max:255',
            ],
            'point'    => [
                'required', 'string', 'max:255',
            ],
            'information'    => [
                'required', 'string', 'max:255',
            ],
        ];
    }
}
