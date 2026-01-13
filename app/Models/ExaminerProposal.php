<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExaminerProposal extends Model
{
    protected $primaryKey = 'proposalID';

    // FIX: Added 'submission_id' to allow mass assignment
    protected $fillable = [
        'submission_id',
        'scheduleID',
        'lecturerID',
        'status'
    ];

    /**
     * Relationship to the Student's Work
     */
    public function submission()
    {
        return $this->belongsTo(PresentationSubmission::class, 'submission_id', 'submission_id');
    }

    /**
     * Relationship to the Presentation Schedule (Time/Slot)
     */
    public function session()
    {
        return $this->belongsTo(PresentationSchedule::class, 'scheduleID', 'scheduleID');
    }

    /**
     * Relationship to the Lecturer being nominated
     */
    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class, 'lecturerID', 'lecturerID');
    }
}
