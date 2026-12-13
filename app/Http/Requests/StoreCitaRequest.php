<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCitaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'codigo_cita' => ['nullable', 'integer', 'min:1', Rule::unique('tbl_citas', 'codigo_cita')],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', 'date_format:H:i', 'max:8'],
            'costo_total' => ['nullable', 'numeric', 'min:0'],
            'id_paciente' => ['required', 'integer', Rule::exists('tbl_pacientes', 'id_paciente')],
            'id_odontologo' => ['required', 'integer', Rule::exists('tbl_odontologos', 'id_odontologo')],
            'numero_consultorio' => ['required', 'integer', Rule::exists('tbl_consultorios', 'numero')],
            'id_estado' => ['required', 'integer', Rule::exists('tbl_estados', 'id_estado')],
            'tratamientos' => ['nullable', 'array'],
            'tratamientos.*.id_tratamiento' => ['required_with:tratamientos', 'integer', Rule::exists('tbl_tratamientos', 'id_tratamiento')],
            'tratamientos.*.detalles' => ['nullable', 'string', 'max:600'],
        ];
    }
}