<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SessionLecturer extends Model
{
    use HasFactory;

    // Explicit table name (not plural by convention)
    protected $table = 'session_lecturer';

    // Mass assignable fields
    protected $fillable = [
        'sessionid',
        'lecturerid',
        'role',
    ];

    /**
     * Relationships
     */

    // SessionLecturer belongs to a ScheduleSession
    public function scheduleSession()
    {
        return $this->belongsTo(ScheduleSession::class, 'sessionid');
    }

    // SessionLecturer belongs to a Lecturer
    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class, 'lecturerid');
    }
}