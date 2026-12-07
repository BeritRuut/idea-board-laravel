<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IdeaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:10000'],
            'status' => ['required', Rule::in(['draft', 'in_progress', 'completed'])],
            'links' => ['nullable', 'array', 'max:10'],
            'links.*' => ['nullable', 'url', 'max:2048'],
            'featured_image' => ['nullable', 'image', 'max:4096'],
            'steps' => ['nullable', 'array', 'max:30'],
            'steps.*.description' => ['required', 'string', 'max:255'],
            'steps.*.completed' => ['sometimes', 'boolean'],
        ];
    }
}
