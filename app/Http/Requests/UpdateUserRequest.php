<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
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
        $userId = $this->route('user')->id;
        return [
            'fin_code' => [
                'required',
                'string',
                'max:7',
                'regex:/^[0-9][A-Z]{2}[0-9][A-Z]{3}$/',
                Rule::unique('users', 'fin_code')->ignore($userId)
            ],
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId)
            ],
            'birth_date' => 'required|date',
            'password' => 'sometimes|nullable|min:8|confirmed',
            'role' => 'required|string',
            'company_id' => 'required|exists:companies,id',
        ];
    }
    public function messages()
    {
        return [
            'fin_code.required' => 'FIN kod daxil edilməlidir',
            'fin_code.unique' => 'Bu FIN kod artıq sistemdə mövcuddur',
            'fin_code.regex' => 'FIN kod formatı düzgün deyil (Nümunə: 1AA2BBB)',
            'fin_code.max' => 'FIN kod maksimum 7 simvol ola bilər',

            'first_name.required' => 'Ad daxil edilməlidir',
            'first_name.max' => 'Ad maksimum 255 simvol ola bilər',
            'last_name.required' => 'Soyad daxil edilməlidir',
            'last_name.max' => 'Soyad maksimum 255 simvol ola bilər',
            'father_name.required' => 'Ata adı daxil edilməlidir',
            'father_name.max' => 'Ata adı maksimum 255 simvol ola bilər',

            'email.required' => 'Email daxil edilməlidir',
            'email.email' => 'Email formatı düzgün deyil',
            'email.unique' => 'Bu email artıq qeydiyyatdan keçib',
            'email.max' => 'Email maksimum 255 simvol ola bilər',

            'birth_date.required' => 'Doğum tarixi daxil edilməlidir',
            'birth_date.date' => 'Doğum tarixi düzgün formatda olmalıdır',
            'birth_date.before' => 'Doğum tarixi bu gündən əvvəl olmalıdır',

            'password.min' => 'Parol ən azı 8 simvoldan ibarət olmalıdır',
            'password.confirmed' => 'Parol təsdiqləməsi uyğun gəlmir',

            'role.required' => 'Rol seçilməlidir',
            'role.in' => 'Seçilən rol yanlışdır',

            'company_id.required' => 'Şirkət seçilməlidir',
            'company_id.exists' => 'Seçilən şirkət sistemdə mövcud deyil',
        ];
    }
    protected function prepareForValidation(): void
    {
        // FIN kodu böyük hərflərə çevir
        if ($this->has('fin_code')) {
            $this->merge([
                'fin_code' => strtoupper($this->fin_code)
            ]);
        }
    }
}
