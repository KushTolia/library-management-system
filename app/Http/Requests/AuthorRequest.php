<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AuthorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $authorId = $this->route('author') ? $this->route('author')->id : null;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('authors')->ignore($authorId),
                'regex:/^[\pL\s\-.\']+$/u',
            ],
        ];
    }
}