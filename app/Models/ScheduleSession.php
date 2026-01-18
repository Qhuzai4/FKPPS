<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduleSession extends Model
{
    use HasFactory;

    // Use plural table name if it differs from 'schedule_sessions'
    protected $table = 'schedule_sessions';

    protected $fillable = [
        'type',
        'date',
        'start_time',
        'end_time',
        'venue_id',
        'lecturer_id',
        'status',
        'submission_id' // CRITICAL: This MUST be here to allow booking [cite: 2026-01-18]
    ];

    /**
     * Get the venue where the session is hosted.
     */
    public function venue()
    {
        // Matches your migration 'venue_id' [cite: 2026-01-18]
        return $this->belongsTo(Venue::class, 'venue_id');
    }

    /**
     * Get the primary lecturer (e.g., the host or supervisor).
     */
    public function lecturer()
    {
        // Matches your migration 'lecturer_id' and the PK 'lecturerID'
        return $this->belongsTo(Lecturer::class, 'lecturer_id', 'lecturerID');
    }

    /**
     * Get all lecturers (Examiners/Chairman) assigned to this session.
     */
    public function lecturers()
    {
        // FIX: Match the column names from your session_lecturer migration [cite: 2026-01-18]
        return $this->belongsToMany(Lecturer::class, 'session_lecturer', 'schedule_session_id', 'lecturer_id')
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * Get the submission associated with this schedule.
     */
    public function submission()
    {
        // The first 'submission_id' is the column in schedule_sessions.
        // The second 'submission_id' is the actual PK in presentation_submissions.
        return $this->belongsTo(PresentationSubmission::class, 'submission_id', 'submission_id');
    }
}
