<?php

namespace App\Http\Requests;

use App\Models\Program;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProgramRequest extends FormRequest
{
    /**
     * Only Admin users can update programs.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    /**
     * Sanitize input before validation (strip budget formatting).
     */
    protected function prepareForValidation(): void
    {
        if ($this->budget) {
            $this->merge(['budget' => str_replace(',', '', $this->budget)]);
        }
    }

    /**
     * Validation rules for updating a program.
     * Same as Store but name uniqueness excludes the current program.
     */
    public function rules(): array
    {
        return [
            'name'               => 'required|string|max:255',
            'description'        => 'nullable|string|max:5000',
            'program_type'       => 'nullable|string|max:100',
            'assistance_mode'    => 'required|in:household,individual',
            'status'             => 'required|in:draft,active,closed,archived',
            'priority'           => 'required|in:low,normal,high,urgent',
            'start_date'         => 'nullable|date|before_or_equal:9999-12-31',
            'end_date'           => 'nullable|date|after_or_equal:start_date|before_or_equal:9999-12-31',
            'registration_start' => 'nullable|date|before_or_equal:9999-12-31',
            'registration_end'   => 'nullable|date|after_or_equal:registration_start|before_or_equal:9999-12-31',
            'banner'             => 'nullable|image',
            'cover'              => 'nullable|image',
            'banner_position'    => 'nullable|json',
            'cover_position'     => 'nullable|json',
            'icon'               => 'nullable|string|max:100',
            'color'              => 'nullable|string|max:20',
            'theme_colors'       => 'nullable|json',
            'eligibility_notes'  => 'nullable|string|max:5000',
            'requirements'       => 'nullable|string|max:5000',
            'budget'             => 'nullable|numeric|min:0|max:99999999999999',
            'supplier'           => 'nullable|string|max:255',
        ];
    }

    /**
     * Human-readable attribute names for error messages.
     */
    public function attributes(): array
    {
        return [
            'name'               => 'Program Name',
            'assistance_mode'    => 'Assistance Mode',
            'start_date'         => 'Start Date',
            'end_date'           => 'End Date',
            'registration_start' => 'Registration Start',
            'registration_end'   => 'Registration End',
            'banner'             => 'Banner Image',
            'cover'              => 'Cover Photo',
            'eligibility_notes'  => 'Eligibility Notes',
        ];
    }
}
