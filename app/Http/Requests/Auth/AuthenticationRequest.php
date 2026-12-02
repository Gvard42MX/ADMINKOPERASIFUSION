<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class AuthenticationRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->input('email'))),
            'remember' => $this->boolean('remember'),
            'captcha' => trim((string) $this->input('captcha')),
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => 'required|email',
            'password' => 'required|string',
            'captcha' => 'required|string',
            'remember' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Field email wajib diisi.',
            'email.email' => 'Field email harus berupa email.',
            'password.required' => 'Field password wajib diisi.',
            'password.string' => 'Field password harus berupa string.',
            'captcha.required' => 'Kode captcha verifikasi wajib diisi.',
            'remember.boolean' => 'Field remember me harus berupa boolean.',
        ];
    }
}
