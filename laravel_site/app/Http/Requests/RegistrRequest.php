<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; // Import the Rule class

class RegistrRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('contacts', 'email'), // Check if the email is unique in the 'contacts' table
            ],
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8',
        ];
    }

    public function messages() // Optional: Customize error messages
    {
        return [
            'email.unique' => 'Пользователь с таким email уже зарегистрирован.', // Custom error message
        ];
    }
}
