<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

class LibrarianRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Assuming only an admin can manage librarians
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        // Make password optional on update, but required on create
        $passwordRule = $this->isMethod('POST') 
            ? ['required', 'confirmed', Password::defaults()] 
            : ['nullable', 'confirmed', Password::defaults()];

        return [
            'name' => ['required', 'string', 'max:255', 'regex:/^[\pL\s\-.\']+$/u'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($this->librarian)],
            'phone_number' => ['required', 'numeric', 'digits_between:10,15'],
            'address' => ['required', 'string', 'not_regex:/^[0-9\s]+$/'],
            'city' => ['required', 'string', 'max:255', 'regex:/^[\pL\s\-.\']+$/u'],
            'state' => ['required', 'string', 'max:255', 'regex:/^[\pL\s\-.\']+$/u'],
            'password' => $passwordRule,
        ];
    }

    /**
     * Get the custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'name.regex' => 'The full name cannot contain numbers.',
            'phone_number.numeric' => 'The phone number can only contain digits.',
            'address.not_regex' => 'The address must contain letters and cannot be only numbers.',
            'city.regex' => 'The city name cannot contain numbers.',
            'state.regex' => 'The state name cannot contain numbers.',
        ];
    }
}