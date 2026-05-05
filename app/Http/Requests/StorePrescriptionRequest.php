<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class StorePrescriptionRequest extends FormRequest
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
        return [
            'patient_id' => 'nullable|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'problem' => 'nullable',
            'tests' => 'nullable',
            'medicines' => 'nullable',
            'new_patient_name' => 'nullable|string|max:255',
            'new_patient_age' => 'nullable|integer|min:0|max:150',
            'new_patient_sex' => 'nullable|in:male,female',
            'new_patient_date' => 'nullable|date',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $hasPatientId = $this->filled('patient_id');
            $hasNewPatient = $this->filled('new_patient_name');

            if (! $hasPatientId && ! $hasNewPatient) {
                $validator->errors()->add('patient_id', 'Please select an existing patient or provide new patient details.');
            }

            if ($hasNewPatient) {
                if (! $this->filled('new_patient_age')) {
                    $validator->errors()->add('new_patient_age', 'Age is required for new patients.');
                }
                if (! $this->filled('new_patient_sex')) {
                    $validator->errors()->add('new_patient_sex', 'Sex is required for new patients.');
                }
                if (! $this->filled('new_patient_date')) {
                    $validator->errors()->add('new_patient_date', 'Date is required for new patients.');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'patient_id.required_without' => 'Patient is required.',
            'doctor_id.required' => 'Doctor is required.',
            'new_patient_name.required' => 'Patient name is required.',
            'new_patient_age.required' => 'Age is required.',
            'new_patient_sex.required' => 'Sex is required.',
            'new_patient_date.required' => 'Date is required.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        \Log::warning('Prescription validation failed', [
            'errors' => $validator->errors()->toArray(),
            'input' => request()->except(['_token']),
        ]);

        // Let Laravel handle the response based on request type (web vs AJAX)
        parent::failedValidation($validator);
    }
}
