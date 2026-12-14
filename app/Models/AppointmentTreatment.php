<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AppointmentTreatment extends Model
{
    protected $fillable = [
        'appointment_id', 'treatment_id', 'quantity', 'unit_price_charged', 'observations',
    ];

    protected function casts(): array
    {
        return ['quantity' => 'decimal:2', 'unit_price_charged' => 'decimal:2'];
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function treatment(): BelongsTo
    {
        return $this->belongsTo(Treatment::class);
    }

    public function supplies(): BelongsToMany
    {
        return $this->belongsToMany(Supply::class, 'appointment_treatment_supplies')
            ->withPivot('quantity_used');
    }
}
