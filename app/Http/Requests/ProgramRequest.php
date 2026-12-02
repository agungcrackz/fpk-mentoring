<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        $program = $this->route('program');

        return [
            'code' => ['required', 'string', 'max:30', 'alpha_dash', Rule::unique('mentoring_programs', 'code')->ignore($program)],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'color_badge' => ['required', 'string', Rule::in(array_keys(config('mentoring.badge_colors')))],
            'is_active' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'code' => strtoupper(trim((string) $this->code)),
        ]);
    }
}
