<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Consultorio extends Model
{
    protected $table = 'tbl_consultorios';
    protected $primaryKey = 'numero';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = ['numero'];

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class, 'numero_consultorio', 'numero');
    }
}