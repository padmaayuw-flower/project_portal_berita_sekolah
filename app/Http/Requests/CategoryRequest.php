<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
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
            'name' => 'required|string|max:100|regex:/^[a-zA-Z0-9\s\-\_]+$/u',
            'description' => 'nullable|string|max:500',
        ];

        // For store requests, name must be unique
        if ($this->isMethod('post')) {
            $rules['name'] .= '|unique:categories';
        }
        // For update requests, name must be unique except for the current category
        elseif ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules['name'] .= '|unique:categories,name,' . $this->route('category')->id;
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
            'name.max' => 'The name may not be greater than 100 characters.',
            'name.unique' => 'The category name has already been taken.',
            'name.regex' => 'The name may only contain letters, numbers, spaces, hyphens, and underscores.',
            'description.max' => 'The description may not be greater than 500 characters.',
        ];
    }
}