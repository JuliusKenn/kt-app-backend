<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePersonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization handled by Firebase middleware
    }

    public function rules(): array
    {
        return [
            'family_tree_id' => 'sometimes|required|integer|exists:family_trees,id',
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'gender' => 'sometimes|required|string|in:male,female,other',
            'date_of_birth' => 'nullable|date',
            'date_of_death' => 'nullable|date|after_or_equal:date_of_birth',
        ];
    }

    public function messages(): array
    {
        return [
            'family_tree_id.required' => 'The family tree ID is required.',
            'family_tree_id.integer' => 'The family tree ID must be an integer.',
            'family_tree_id.exists' => 'The specified family tree does not exist.',
            'first_name.required' => 'The first name is required.',
            'first_name.string' => 'The first name must be a string.',
            'first_name.max' => 'The first name may not be greater than 255 characters.',
            'last_name.required' => 'The last name is required.',
            'last_name.string' => 'The last name must be a string.',
            'last_name.max' => 'The last name may not be greater than 255 characters.',
            'gender.required' => 'The gender is required.',
            'gender.in' => 'The gender must be one of: male, female, other.',
            'date_of_birth.date' => 'The date of birth must be a valid date.',
            'date_of_death.date' => 'The date of death must be a valid date.',
            'date_of_death.after_or_equal' => 'The date of death must be after or equal to the date of birth.',
        ];
    }
}

