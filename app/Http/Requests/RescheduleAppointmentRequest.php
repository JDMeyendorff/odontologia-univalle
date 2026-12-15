<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RescheduleAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'reception') ?? false;
    }

    public function rules(): array
    {
        return [
            'starts_at' => [
                'required',
                'date',
            ],
            'ends_at' => [
                'required',
                'date',
                'after:starts_at',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'ends_at.after' => 'La hora de fin debe ser posterior a la hora de inicio.',
        ];
    }
}
