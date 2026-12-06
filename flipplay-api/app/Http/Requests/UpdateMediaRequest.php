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
        $media = $this->route('media');

        return [
            'title' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('media', 'title')->ignore($media),
            ],
            'type' => 'sometimes|required|in:anime,drama,manga,light_novel',
            'genre' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'release_year' => 'sometimes|nullable|digits:4',
        ];
    }
}
