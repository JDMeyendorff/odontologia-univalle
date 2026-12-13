<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Odontologo extends Model
{
    protected $table = 'tbl_odontologos';
    protected $primaryKey = 'id_odontologo';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'id_odontologo',
        'nombre',
        'registro_profesional',
        'telefono',
        'email',
        'id_especialidad',
    ];

    public function especialidad(): BelongsTo
    {
        return $this->belongsTo(Especialidad::class, 'id_especialidad', 'id_especialidad');
    }

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class, 'id_odontologo', 'id_odontologo');
    }
}