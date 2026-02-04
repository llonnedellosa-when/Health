<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HealthProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'resident_id', 'blood_type', 'height', 'weight', 'bmi',
        'is_pregnant', 'pregnancy_week', 'is_smoker', 'is_drinker',
        'allergies', 'medications', 'chronic_conditions',
        'philhealth_number', 'medical_history_notes',
        'emergency_contact', 'emergency_phone'
    ];

    protected $casts = [
        'allergies' => 'array',
        'medications' => 'array',
        'chronic_conditions' => 'array',
        'is_pregnant' => 'boolean',
        'is_smoker' => 'boolean',
        'is_drinker' => 'boolean',
        'height' => 'float',
        'weight' => 'float',
        'bmi' => 'float',
    ];

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    public function clinicVisits()
    {
        return $this->hasMany(ClinicVisit::class);
    }

    public function vaccinations()
    {
        return $this->hasMany(Vaccination::class);
    }

    public function programParticipants()
    {
        return $this->hasMany(ProgramParticipant::class, 'resident_id', 'resident_id');
    }

    public function calculateBMI()
    {
        if ($this->height && $this->weight) {
            $heightInMeters = $this->height / 100;
            $this->bmi = $this->weight / ($heightInMeters * $heightInMeters);
            $this->save();
        }
        return $this->bmi;
    }

    public function getBMICategory()
    {
        if (!$this->bmi) return null;
        
        if ($this->bmi < 18.5) return 'Underweight';
        if ($this->bmi < 25) return 'Normal';
        if ($this->bmi < 30) return 'Overweight';
        return 'Obese';
    }

    // Get age of resident
    public function getAgeAttribute()
    {
        return $this->resident ? $this->resident->age : null;
    }

    // Get full name of resident
    public function getFullNameAttribute()
    {
        return $this->resident ? $this->resident->full_name : null;
    }

    // Check if has any chronic conditions
    public function getHasChronicConditionsAttribute()
    {
        return !empty($this->chronic_conditions);
    }

    // Check if has any allergies
    public function getHasAllergiesAttribute()
    {
        return !empty($this->allergies);
    }

    // Check if taking any medications
    public function getHasMedicationsAttribute()
    {
        return !empty($this->medications);
    }

    // Get last clinic visit
    public function lastClinicVisit()
    {
        return $this->clinicVisits()->latest()->first();
    }

    // Get last vaccination
    public function lastVaccination()
    {
        return $this->vaccinations()->latest()->first();
    }

    // Get active programs
    public function activePrograms()
    {
        return $this->programParticipants()
            ->whereHas('program', function($query) {
                $query->where('is_active', true);
            })
            ->with('program')
            ->get();
    }
}