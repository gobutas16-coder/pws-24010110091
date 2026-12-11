<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDistrictRequest extends FormRequest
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
        $district = $this->route('district');

        return [
            'city_id' => [
                ...$presence,
                'integer',
                Rule::exists('cities', 'id')->whereNull('deleted_at')
            ],
            'code' => [
                ...$presence,
                'string',
                'max:10',
                Rule::unique('districts', 'code')->ignore($district->id)
            ],
            'name' => [...$presence, 'string', 'max:100'],
        ];
    }
}
