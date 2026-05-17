<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourierRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $courierId = $this->route('courier')->id;

        return [
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('couriers', 'code')->ignore($courierId),
            ],
            'name' => ['required', 'string', 'max:150'],
            'level' => ['required', 'integer', 'between:1,5'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => [
                'nullable',
                'email',
                'max:100',
                Rule::unique('couriers', 'email')->ignore($courierId),
            ],
            'vehicle_type' => ['nullable', 'string', 'max:50'],
            'plate_number' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'registered_at' => ['required', 'date'],
            'is_active' => ['required', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
