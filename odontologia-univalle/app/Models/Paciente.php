<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paciente extends Model
{
    protected $table = 'tbl_pacientes';
    protected $primaryKey = 'id_paciente';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'id_paciente',
        'nombre',
        'email',
        'direccion',
        'telefono',
    ];

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class, 'id_paciente', 'id_paciente');
    }
}