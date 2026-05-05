<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDoctorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $doctorId = $this->route('id');

        $rules = [
            'name' => 'string|max:255',
            'license' => ['string', Rule::unique('doctors', 'license')->ignore($doctorId)],
            'phone' => 'string|max:20',
            'address' => 'string',
            'degrees' => 'nullable|array',
            'password' => 'nullable|string|min:8|confirmed',
        ];

        if (auth()->user()->role === 'superadmin') {
            $rules['email'] = ['email', Rule::unique('doctors', 'email')->ignore($doctorId)];
        } else {
            $rules['email'] = 'nullable';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'license.unique' => 'This license number is already registered.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
        ];
    }
}
