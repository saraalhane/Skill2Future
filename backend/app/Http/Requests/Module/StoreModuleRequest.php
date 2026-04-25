<?php

namespace App\Http\Requests\Module;

use Illuminate\Foundation\Http\FormRequest;

class StoreModuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()->role, ['admin', 'instructor']);
    }

    public function rules(): array
    {
        return [
            'title'            => ['required', 'string', 'max:255'],
            'description'      => ['nullable', 'string', 'max:1000'],
            'content'          => ['nullable', 'string'],
            'level'            => ['required', 'in:beginner,intermediate,advanced'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:9999'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'            => 'Le titre du module est obligatoire.',
            'level.in'                  => 'Le niveau doit être : débutant, intermédiaire ou avancé.',
            'duration_minutes.required' => 'La durée est obligatoire.',
            'duration_minutes.min'      => 'La durée doit être d\'au moins 1 minute.',
        ];
    }
}
