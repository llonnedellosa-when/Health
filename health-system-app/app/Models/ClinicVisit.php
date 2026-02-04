<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClinicVisit extends Model
{
    use HasFactory;

    protected $fillable = [
        'resident_id',
        'visit_date',
        'visit_time',
        'visit_type',
        'symptoms',
        'diagnosis',
        'prescription',
        'blood_pressure',
        'temperature',
        'weight',
        'height',
        'notes'
    ];

    protected $casts = [
        'visit_date' => 'date',
        'temperature' => 'decimal:2',
        'weight' => 'decimal:2',
        'height' => 'decimal:2',
    ];

    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }
}