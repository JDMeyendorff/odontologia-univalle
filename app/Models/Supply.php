<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Supply extends Model
{
    protected $fillable = ['name', 'quantity_on_hand', 'unit_of_measure', 'is_active'];

    protected function casts(): array
    {
        return ['quantity_on_hand' => 'decimal:3', 'is_active' => 'boolean'];
    }

    public function appointmentTreatments(): BelongsToMany
    {
        return $this->belongsToMany(AppointmentTreatment::class, 'appointment_treatment_supplies')
            ->withPivot('quantity_used');
    }
}
