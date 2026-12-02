<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SessionOpenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isMentor() || $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'meeting_number' => ['required', 'integer', 'min:1', 'max:99'],
            'title' => ['required', 'string', 'max:150'],
            'late_after_minutes' => ['required', 'integer', 'min:0', 'max:180'],
        ];
    }
}
