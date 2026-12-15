<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'reception') ?? false;
    }

    public function rules(): array
    {
        return [
            'patient_id' => [
                'required',
                'integer',
                Rule::exists('patients', 'id')->where('is_active', true),
            ],
            'dentist_id' => [
                'required',
                'integer',
                Rule::exists('dentists', 'id')->where('is_active', true),
            ],
            'office_id' => [
                'required',
                'integer',
                Rule::exists('offices', 'id')->where('is_active', true),
            ],
            'starts_at' => [
                'required',
                'date',
            ],
            'ends_at' => [
                'required',
                'date',
                'after:starts_at',
            ],
            'reason' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'patient_id.exists' => 'El paciente seleccionado no existe o está inactivo.',
            'dentist_id.exists' => 'El odontólogo seleccionado no existe o está inactivo.',
            'office_id.exists' => 'El consultorio seleccionado no existe o está inactivo.',
            'ends_at.after' => 'La hora de fin debe ser posterior a la hora de inicio.',
        ];
    }
}
