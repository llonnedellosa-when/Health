<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vaccination extends Model
{
    use HasFactory;

    protected $fillable = [
        'resident_id',
        'vaccine_type',
        'vaccine_name',
        'vaccination_date',
        'vaccination_time',
        'dose_number',
        'total_doses',
        'next_dose_date',
        'status',
        'healthcare_provider',
        'notes',
    ];

    protected $casts = [
        'vaccination_date' => 'date',
        'next_dose_date' => 'date',
    ];

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }
}