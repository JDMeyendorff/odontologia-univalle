<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tratamiento extends Model
{
    protected $table = 'tbl_tratamientos';
    protected $primaryKey = 'id_tratamiento';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'id_tratamiento',
        'nombre',
        'descripcion',
        'costo',
    ];

    protected function casts(): array
    {
        return ['costo' => 'decimal:2'];
    }

    public function citas(): BelongsToMany
    {
        return $this->belongsToMany(
            Cita::class,
            'tbl_realizar',
            'id_tratamiento',
            'codigo_cita',
            'id_tratamiento',
            'codigo_cita'
        )->withPivot('detalles')->withTimestamps();
    }
}