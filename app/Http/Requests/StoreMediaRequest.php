<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255|unique:media,title',
            'type' => 'required|in:anime,drama,manga,light_novel',
            'genre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'release_year' => 'nullable|digits:4',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi.',
            'title.unique' => 'Judul media sudah tersedia.',
            'type.required' => 'Jenis media wajib dipilih.',
            'type.in' => 'Jenis media tidak valid.',
            'genre.required' => 'Genre wajib diisi.',
        ];
    }
}
