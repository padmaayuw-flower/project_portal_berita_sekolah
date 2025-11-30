<?php

namespace App\Http\Requests;

use App\Rules\StrongPassword;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'role' => 'required|in:admin,user',
            'password' => ['nullable', 'confirmed', new StrongPassword],
        ];

        // For store requests, email must be unique
        if ($this->isMethod('post')) {
            $rules['email'] .= '|unique:users';
        }
        // For update requests, email must be unique except for the current user
        elseif ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules['email'] .= '|unique:users,email,' . $this->route('user')->id;
        }

        // Password is required for store requests
        if ($this->isMethod('post')) {
            $rules['password'] = ['required', 'confirmed', new StrongPassword];
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'The name field is required.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'email.required' => 'The email field is required.',
            'email.email' => 'The email must be a valid email address.',
            'email.unique' => 'The email has already been taken.',
            'role.required' => 'The role field is required.',
            'role.in' => 'The selected role is invalid.',
            'password.required' => 'The password field is required.',
            'password.confirmed' => 'The password confirmation does not match.',
        ];
    }
}