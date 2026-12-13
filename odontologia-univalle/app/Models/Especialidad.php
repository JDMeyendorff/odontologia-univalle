<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Especialidad extends Model
{
    protected $table = 'tbl_especialidades';
    protected $primaryKey = 'id_especialidad';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = ['id_especialidad', 'nombre'];

    public function odontologos(): HasMany
    {
        return $this->hasMany(Odontologo::class, 'id_especialidad', 'id_especialidad');
    }
}