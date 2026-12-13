<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Estado extends Model
{
    protected $table = 'tbl_estados';
    protected $primaryKey = 'id_estado';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = ['id_estado', 'nombre'];

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class, 'id_estado', 'id_estado');
    }
}