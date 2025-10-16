<?php

namespace App\Http\Requests\User;

use App\Helpers\ResponseHelper;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|min:3',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:8|max:100|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[@$!%*#?&])/',
        ];
    }

    public function messages(): array
    {
        return [
            'password.confirmed' => 'The password and confirmation password do not match.',
            'password.required' => 'Please enter a password.',
            'password.min' => 'Password must be at least :min characters.',
            'password.max' => 'Password must be at least :min characters.',
            'password.regex' => 'The password must contain at least one lowercase letter, one uppercase letter, one number, and one special character.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        // Get only the first error for each field
        $cleanErrors = [];
        foreach ($validator->errors()->messages() as $field => $errors) {
            $cleanErrors[$field] = $errors[0]; // First error only
        }

        throw new HttpResponseException(ResponseHelper::errorResponse(422, 'Validation failed', $cleanErrors));
    }
    
}
