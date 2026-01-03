<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFamilyTreeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization handled by Firebase middleware
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The family tree name is required.',
            'name.string' => 'The family tree name must be a string.',
            'name.max' => 'The family tree name may not be greater than 255 characters.',
            'description.string' => 'The description must be a string.',
        ];
    }
}

