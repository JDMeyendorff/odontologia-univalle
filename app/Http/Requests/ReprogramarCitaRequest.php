<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReprogramarCitaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', 'date_format:H:i', 'max:8'],
            'id_odontologo' => ['nullable', 'integer', Rule::exists('tbl_odontologos', 'id_odontologo')],
            'numero_consultorio' => ['nullable', 'integer', Rule::exists('tbl_consultorios', 'numero')],
            'id_estado' => ['nullable', 'integer', Rule::exists('tbl_estados', 'id_estado')],
        ];
    }
}