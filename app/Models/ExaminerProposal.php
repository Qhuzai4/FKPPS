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
    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class, 'lecturerID', 'lecturerID');
    }

    public function submission()
    {
        return $this->belongsTo(PresentationSubmission::class, 'submission_id', 'submission_id');
    }

    public function schedule()
    {
        // Links proposalID to the schedule where the presentation happens
        return $this->belongsTo(PresentationSchedule::class, 'scheduleID', 'scheduleID');
    }
}
