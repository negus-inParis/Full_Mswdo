<?php

namespace App\Http\Requests;

use App\Models\EnrollmentDraft;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDraftRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'strategy' => ['sometimes', 'string', Rule::in(EnrollmentDraft::validStrategies())],
            'filters'  => ['sometimes', 'array'],
            'filters.barangay' => ['nullable', 'string', 'max:255'],
            'filters.search'   => ['nullable', 'string', 'max:255'],
            'filters.sex'      => ['nullable', 'string', Rule::in(['Male', 'Female'])],
            'filters.is_4ps'   => ['nullable', 'boolean'],
            'filters.is_ip'    => ['nullable', 'boolean'],
            'filters.age_min'  => ['nullable', 'integer', 'min:0', 'max:150'],
            'filters.age_max'  => ['nullable', 'integer', 'min:0', 'max:150'],
        ];
    }
}
