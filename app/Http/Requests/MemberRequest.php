<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin() || $this->user()->isMentor();
    }

    public function rules(): array
    {
        return [
            'npm' => ['required', 'digits:8'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:100', 'unique:users,email'],
            'prodi' => ['nullable', 'string', Rule::in(config('mentoring.prodi_list'))],
            'phone' => ['nullable', 'string', 'max:25'],
        ];
    }
}
