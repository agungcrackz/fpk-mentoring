<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'program_id' => ['required', 'exists:mentoring_programs,id'],
            'name' => ['required', 'string', 'max:120'],
            'mentor_id' => ['required', 'exists:users,id'],
            'schedule_info' => ['nullable', 'string', 'max:150'],
        ];
    }
}
