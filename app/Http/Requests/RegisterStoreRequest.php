<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // 'profile_picture' => 'required|image',
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required',
            'role' => 'required|in:buyer,store',
        ];
    }

    public function attributes()
    {
        return [
            // 'profie_picture' => 'Foto Profil',
            'name' => 'Nama',
            'emai' => 'Email',
            'password' => 'Kata Sandi',
            'role' => 'Peran'
        ];
    }
}
