<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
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
            'fin_code' => 'required|unique:users,fin_code',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email',
            'birth_date' => 'required|date',
            'password' => 'required|min:8',
            'role' => 'required|string',
            'company_id' => 'required|exists:companies,id',
        ];
    }
    public function messages()
    {
        return [
            'fin_code.required' => 'FIN kod daxil edilməlidir',
            'fin_code.unique' => 'Bu FIN kod artıq sistemdə mövcuddur',
            'email.required' => 'Email daxil edilməlidir',
            'email.unique' => 'Bu email artıq qeydiyyatdan keçib',
            'first_name.required' => 'Ad daxil edilməlidir',
            'last_name.required' => 'Soyad daxil edilməlidir',
        ];
    }
}
