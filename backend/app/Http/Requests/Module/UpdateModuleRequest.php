<?php

namespace App\Http\Requests\Module;

use Illuminate\Foundation\Http\FormRequest;

class UpdateModuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        $module = $this->route('module');

        return $this->user()->isAdmin()
            || $this->user()->id === $module->instructor_id;
    }

    public function rules(): array
    {
        return [
            'title'            => ['sometimes', 'string', 'max:255'],
            'description'      => ['nullable', 'string', 'max:1000'],
            'content'          => ['nullable', 'string'],
            'level'            => ['sometimes', 'in:beginner,intermediate,advanced'],
            'duration_minutes' => ['sometimes', 'integer', 'min:1', 'max:9999'],
            'is_published'     => ['sometimes', 'boolean'],
        ];
    }
}
