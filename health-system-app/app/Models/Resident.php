<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Resident extends Model
{
    use HasFactory;

    protected $fillable = [
        'resident_id',
        'first_name',
        'last_name',
        'middle_name',
        'date_of_birth',
        'gender',
        'contact_number',
        'address',
        'civil_status',
        'occupation',
        'medical_history',
        'allergies',
        'status'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    // Accessors (computed attributes)
    protected $appends = ['age', 'full_name'];

    /**
     * Get the resident's age.
     */
    public function getAgeAttribute(): int
    {
        return Carbon::parse($this->date_of_birth)->age;
    }

    /**
     * Get the resident's full name.
     */
    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    // Relationships
    public function clinicVisits(): HasMany
    {
        return $this->hasMany(ClinicVisit::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function vaccinations(): HasMany
    {
        return $this->hasMany(Vaccination::class);
    }

    public function maternalHealth()
    {
        return $this->hasOne(MaternalHealth::class);
    }
}