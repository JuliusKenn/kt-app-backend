<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRelationshipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization handled by Firebase middleware
    }

    public function rules(): array
    {
        return [
            'person_id' => 'sometimes|required|integer|exists:people,id',
            'related_person_id' => 'sometimes|required|integer|exists:people,id|different:person_id',
            'relationship_type' => 'sometimes|required|string|in:parent,child,spouse',
        ];
    }

    public function messages(): array
    {
        return [
            'person_id.required' => 'The person ID is required.',
            'person_id.integer' => 'The person ID must be an integer.',
            'person_id.exists' => 'The specified person does not exist.',
            'related_person_id.required' => 'The related person ID is required.',
            'related_person_id.integer' => 'The related person ID must be an integer.',
            'related_person_id.exists' => 'The specified related person does not exist.',
            'related_person_id.different' => 'A person cannot have a relationship with themselves.',
            'relationship_type.required' => 'The relationship type is required.',
            'relationship_type.in' => 'The relationship type must be one of: parent, child, spouse.',
        ];
    }
}

