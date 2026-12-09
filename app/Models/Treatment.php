<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Treatment extends Model
{
    protected $fillable = ['name', 'description', 'base_price', 'estimated_duration_minutes', 'is_active'];

    protected function casts(): array
    {
        return ['base_price' => 'decimal:2', 'is_active' => 'boolean'];
    }

    public function appointmentTreatments(): HasMany
    {
        return $this->hasMany(AppointmentTreatment::class);
    }
}
