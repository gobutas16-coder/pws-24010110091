<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCityRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $presence = $this->isMethod('patch') ? ['sometimes', 'required'] : ['required'];
        $city = $this->route('city');

        return [
            'province_id' => [
                ...$presence,
                'integer',
                Rule::exists('provinces', 'id')->whereNull('deleted_at')
            ],
            'code' => [
                ...$presence,
                'string',
                'max:10',
                Rule::unique('cities', 'code')->ignore($city->id)
            ],
            'name' => [...$presence, 'string', 'max:100'],
        ];
    }
}
