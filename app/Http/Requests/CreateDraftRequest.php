<?php

namespace App\Http\Requests;

use App\Models\EnrollmentDraft;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateDraftRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'strategy' => ['required', 'string', Rule::in(EnrollmentDraft::validStrategies())],
        ];
    }

    public function messages(): array
    {
        return [
            'strategy.required' => 'An enrollment strategy must be selected.',
            'strategy.in'       => 'Invalid enrollment strategy.',
        ];
    }
}
