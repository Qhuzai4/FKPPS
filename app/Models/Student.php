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
     * Relationship: Fixes the error in Student Dashboard
     */
    public function program()
    {
        return $this->belongsTo(Program::class, 'programID', 'programID');
    }

    /**
     * Relationship: Connects the profile to the main login account
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }

    /**
     * Relationship: Connects the student to their supervisor (Lecturer)
     */
    public function supervisor()
    {
        return $this->belongsTo(Lecturer::class, 'lecturerID', 'lecturerID');
    }

    //Student connect to schedule session
    public function schedules()
    {
        return $this->belongsToMany(ScheduleSession::class);
    }

}
