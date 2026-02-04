<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HealthProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'program_name', 'program_code', 'program_type', 'description',
        'start_date', 'end_date', 'is_active', 'target_participants', 'requirements'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'requirements' => 'array',
    ];

    public function participants()
    {
        return $this->hasMany(ProgramParticipant::class);
    }

    public function activeParticipants()
    {
        return $this->participants()->where('status', 'active');
    }

    public function getParticipantCountAttribute()
    {
        return $this->participants()->count();
    }

    public function getCompletionRateAttribute()
    {
        $total = $this->participants()->count();
        $completed = $this->participants()->where('status', 'completed')->count();
        
        return $total > 0 ? round(($completed / $total) * 100, 2) : 0;
    }
}

