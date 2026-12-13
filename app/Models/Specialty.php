<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Specialty extends Model
{
    protected $fillable = ['name', 'description'];

    public function dentists(): BelongsToMany
    {
        return $this->belongsToMany(Dentist::class, 'dentist_specialty');
    }
}
