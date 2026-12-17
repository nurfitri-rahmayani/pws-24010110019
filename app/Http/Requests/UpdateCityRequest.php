<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $presence = $this->isMethod('put') ? ['required'] : ['sometimes', 'required'];

        return [
            'province_id' => [
                ...$presence,
                'integer',
                Rule::exists('provinces', 'id')->whereNull('deleted_at'),
            ],
            'code' => [
                ...$presence,
                'string',
                'max:10',
                Rule::unique('cities', 'code')->ignore($this->route('city')),
            ],
            'name' => [...$presence, 'string', 'max:100'],
        ];
    }
}