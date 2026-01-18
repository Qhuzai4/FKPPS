<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduleSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'type', 'date', 'start_time', 'end_time',
        'venue_id', 'lecturer_id', 'status'
    ];

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'schedule_student');
    }

    public function submission() {
        return $this->belongsTo(Submission::class);
    }

    // New: Many-to-Many with lecturers
    public function lecturers()
    {
        return $this->belongsToMany(Lecturer::class, 'session_lecturer', 'sessionid', 'lecturerid')
                    ->withPivot('role') // store role (supervisor/examiner)
                    ->withTimestamps();
    }
}