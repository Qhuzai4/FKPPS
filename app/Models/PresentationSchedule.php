<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PresentationSchedule extends Model
{
    protected $table = 'presentation_schedules';
    protected $primaryKey = 'scheduleID';
    // Ensure 'submission_id' is in fillable if it exists in your table
    protected $fillable = ['userID', 'submission_id', 'type', 'date', 'time', 'venue'];

    /**
     * Relationship: A schedule belongs to a student.
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }

    /**
     * Relationship: Link the schedule to the specific submission.
     * This fixes the "Call to undefined method" error in the controller.
     */
    public function submission()
    {
        // If your table has a submission_id column:
        return $this->belongsTo(PresentationSubmission::class, 'submission_id', 'submission_id');

        // IF your table only has userID, use this instead:
        // return $this->hasOne(PresentationSubmission::class, 'submitter_id', 'userID');
    }

    /**
     * Relationship: A schedule has multiple evaluations (examiners).
     * FIX: Changed foreign key from 'submission_id' to 'schedule_id'.
     */
    // app/Models/PresentationSchedule.php

    public function evaluations()
    {
        /**
         * FIX: The foreign key in the 'evaluations' table should be 'schedule_id',
         * not 'submission_id'.
         */
        return $this->hasMany(Evaluation::class, 'schedule_id', 'scheduleID');
    }
}
