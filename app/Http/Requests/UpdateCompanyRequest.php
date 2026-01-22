<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCompanyRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'voen' => [
                'required',
                'string',
                'size:10',
                'regex:/^[0-9]+$/',
                Rule::unique('companies', 'voen')->ignore($this->company->id)
            ],
            'legal_name' => 'required|string|max:255',
            'status' => 'nullable|boolean',
        ];
    }
    public function messages(): array
    {
        return [
            'voen.required' => 'VÖEN daxil edilməlidir',
            'voen.size' => 'VÖEN 10 rəqəmdən ibarət olmalıdır',
            'voen.regex' => 'VÖEN yalnız rəqəmlərdən ibarət olmalıdır',
            'voen.unique' => 'Bu VÖEN artıq mövcuddur',
            'legal_name.required' => 'Hüquqi ad daxil edilməlidir',
            'legal_name.max' => 'Hüquqi ad maksimum 255 simvol ola bilər',
        ];
    }
}
