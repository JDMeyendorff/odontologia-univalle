<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'reception') ?? false;
    }

    public function rules(): array
    {
        $patientId = $this->route('patient')?->id;

        return [
            'document_type' => ['required', 'string', Rule::in(['CC', 'TI', 'CE', 'PAS'])],
            'document_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('patients', 'document_number')
                    ->ignore($patientId)
                    ->where(fn ($query) => $query->where('document_type', $this->input('document_type'))),
            ],
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'patient_type' => ['required', 'string', Rule::in(['student', 'teacher', 'external'])],
            'gender' => ['nullable', 'string', Rule::in(['M', 'F', 'Otro'])],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:180'],
        ];
    }

    public function messages(): array
    {
        return [
            'document_number.unique' => 'Ya existe otro paciente con ese tipo y número de documento.',
            'patient_type.in' => 'El tipo de paciente debe ser Estudiante, Docente o Externo.',
            'birth_date.before_or_equal' => 'La fecha de nacimiento no puede ser futura.',
        ];
    }
}
