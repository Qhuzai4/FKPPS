<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';
    protected $primaryKey = 'studentID';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'studentID',
        'lecturerID',
        'userID',
        'programID',
        'studentName',
        'studentEmail'
    ];

    /**
     * Relationship: Link to the Lecturer who is this student's Supervisor.
     * This fixes the RelationNotFoundException in the Manager Report.
     */
    public function lecturer()
    {
        // Links 'lecturerID' (FK in students) to 'lecturerID' (PK in lecturers)
        return $this->belongsTo(Lecturer::class, 'lecturerID', 'lecturerID');
    }

    // --- YOUR EXISTING RELATIONSHIPS ---

    public function program()
    {
        return $this->belongsTo(Program::class, 'programID', 'programID');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }

    public function supervisor()
    {
        return $this->belongsTo(Lecturer::class, 'lecturerID', 'lecturerID');
    }

    public function schedules()
    {
        return $this->belongsToMany(ScheduleSession::class);
    }

    public function latestSubmission()
    {
        // Fix: Tell latestOfMany to use 'submission_id' instead of the default 'id'
        return $this->hasOne(PresentationSubmission::class, 'submitter_id', 'userID')
            ->latestOfMany('submission_id');
    }
}
