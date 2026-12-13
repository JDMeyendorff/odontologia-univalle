<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Cita extends Model
{
    protected $table = 'tbl_citas';
    protected $primaryKey = 'codigo_cita';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'codigo_cita',
        'fecha',
        'hora',
        'costo_total',
        'id_paciente',
        'id_odontologo',
        'numero_consultorio',
        'id_estado',
        'hora_fin'
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'costo_total' => 'decimal:2',
        ];
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'id_paciente', 'id_paciente');
    }

    public function odontologo(): BelongsTo
    {
        return $this->belongsTo(Odontologo::class, 'id_odontologo', 'id_odontologo');
    }

    public function consultorio(): BelongsTo
    {
        return $this->belongsTo(Consultorio::class, 'numero_consultorio', 'numero');
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class, 'id_estado', 'id_estado');
    }

    public function tratamientos(): BelongsToMany
    {
        return $this->belongsToMany(
            Tratamiento::class,
            'tbl_realizar',
            'codigo_cita',
            'id_tratamiento',
            'codigo_cita',
            'id_tratamiento'
        )->withPivot('detalles')->withTimestamps();
    }
}