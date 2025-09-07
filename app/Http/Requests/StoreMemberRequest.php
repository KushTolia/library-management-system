<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreMemberRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Assuming any admin/librarian can create a member
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'regex:/^[\pL\s\-.\']+$/u'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone_number' => ['required', 'numeric', 'digits_between:10,15'],
            'address' => ['required', 'string', 'not_regex:/^[0-9\s]+$/'],
            'city' => ['required', 'string', 'max:255', 'regex:/^[\pL\s\-.\']+$/u'],
            'state' => ['required', 'string', 'max:255', 'regex:/^[\pL\s\-.\']+$/u'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'can_borrow' => 'sometimes|boolean',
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
            'phone_number.digits_between' => 'The phone number must be between 10 and 15 digits.',
            'address.not_regex' => 'The address must contain letters and cannot be only numbers.',
            'city.regex' => 'The city name cannot contain numbers.',
            'state.regex' => 'The state name cannot contain numbers.',
        ];
    }
}
