<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dentist extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name', 'last_name', 'professional_license', 'phone', 'email', 'hire_date', 'is_active',
    ];

    protected function casts(): array
    {
        return ['hire_date' => 'date', 'is_active' => 'boolean'];
    }

    public function specialties(): BelongsToMany
    {
        return $this->belongsToMany(Specialty::class, 'dentist_specialty');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
