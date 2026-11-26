<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('media', 'title')->ignore($this->route('media')),
            ],
            'type' => ['sometimes', 'required', 'in:anime,manga,drama'],
            'genre' => ['sometimes', 'required', 'string', 'max:100'],
            'year' => ['sometimes', 'required', 'integer', 'between:1900,'.(now()->year + 1)],
            'rating' => ['sometimes', 'numeric', 'between:0,10'],
            'episodes' => ['sometimes', 'nullable', 'integer', 'min:1'],
            'studio' => ['sometimes', 'nullable', 'string', 'max:255'],
            'chapters' => ['sometimes', 'nullable', 'integer', 'min:1'],
            'author' => ['sometimes', 'nullable', 'string', 'max:255'],
            'country' => ['sometimes', 'nullable', 'string', 'max:100'],
        ];
    }
}
