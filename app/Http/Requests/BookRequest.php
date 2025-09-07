<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Assuming any authenticated admin can perform this action
    }

    public function rules(): array
    {
        // 'sometimes' allows the cover image to be optional on update
        $imageRule = $this->isMethod('put') || $this->isMethod('patch') ? 'sometimes' : 'required';

        return [
            'title' => [
                'required',
                'string',
                'max:255',
                // FIX: Add a rule to ensure the title is not just numbers
                'not_regex:/^[0-9]+$/',
            ],
            'author_id' => 'required|exists:authors,id',
            'genre_id' => 'required|exists:genres,id',
            'publication_year' => 'required|digits:4|integer|min:1900|max:' . (date('Y')),
            'total_copies' => 'required|integer|min:1',
            'cover_image' => [
                $imageRule,
                'image', // This rule validates that the file is an actual image (jpg, png, gif, svg, etc.)
                'mimes:jpeg,png,jpg,gif', // Be more specific about the allowed formats
                'max:2048' // 2MB max file size
            ],
        ];
    }
    public function messages(): array
    {
        return [
            'title.not_regex' => 'The book title must contain letters and cannot be only numbers.',
            'cover_image.required' => 'A cover image is required when adding a new book.',
            'cover_image.image' => 'The uploaded file must be an image.',
            'cover_image.mimes' => 'The cover image must be a file of type: jpeg, png, jpg, gif.',
        ];
    }
}