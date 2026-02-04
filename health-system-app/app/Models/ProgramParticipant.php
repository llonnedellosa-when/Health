<?php
    
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramParticipant extends Model
{
    use HasFactory;

    protected $fillable = [
        'program_id', 'resident_id', 'enrollment_date', 'completion_date',
        'status', 'attendance_records', 'progress_notes', 'remarks'
    ];

    protected $casts = [
        'enrollment_date' => 'date',
        'completion_date' => 'date',
        'attendance_records' => 'array',
        'progress_notes' => 'array',
    ];

    public function program()
    {
        return $this->belongsTo(HealthProgram::class);
    }

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }
}