<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExemptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'family_id' => ['required', 'integer', 'exists:faced,family_id'],
            'member_id' => ['nullable', 'integer', 'exists:faced_members,member_id'],
            'reason'    => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'family_id.required' => 'A family ID is required for exemption.',
            'family_id.exists'   => 'The specified family does not exist.',
            'member_id.exists'   => 'The specified member does not exist.',
        ];
    }
}
