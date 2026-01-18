<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $primaryKey = 'evaluation_id';

    protected $fillable = [
        'submission_id',
        'schedule_id', // FIXED: Added this to allow saving to the database
        'examiner_id',
        'status',
        'marking_data',
        'comments',
        'evaluation_date'
    ];

    protected $casts = [
        'marking_data' => 'array',
        'evaluation_date' => 'date',
    ];

    /**
     * Relationship to the Student's Work
     */
    public function submission()
    {
        return $this->belongsTo(PresentationSubmission::class, 'submission_id', 'submission_id');
    }

    /**
     * Relationship to the Examiner (Lecturer)
     */
    public function examiner()
    {
        return $this->belongsTo(Lecturer::class, 'examiner_id', 'lecturerID');
    }

    /**
     * Relationship to the Schedule Slot (Module 3)
     */
    public function schedule()
    {
        return $this->belongsTo(PresentationSchedule::class, 'schedule_id', 'scheduleID');
    }

    public function getFinalGradeAttribute()
    {
        $average = $this->marking_data['average_score'] ?? 0;

        if ($average >= 4.5) return 'A (Excellent)';
        if ($average >= 3.7) return 'B (Good)';
        if ($average >= 3.0) return 'C (Satisfactory)';
        return 'D/F (Refer/Fail)';
    }
}
