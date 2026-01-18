<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PresentationSchedule extends Model
{
    protected $table = 'presentation_schedules';
    protected $primaryKey = 'scheduleID';
    protected $fillable = ['userID', 'type', 'date', 'time', 'venue'];

    // Relationship: A schedule belongs to a user (student)
    public function student()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }

    /**
     * Relationship: A schedule can have multiple evaluations (one per examiner).
     * This fills the 'Examiners' column in your scheduled.blade.php.
     */
    public function evaluations()
    {
        // Links to the Evaluation model using scheduleID
        return $this->hasMany(Evaluation::class, 'submission_id', 'scheduleID');
    }
}
