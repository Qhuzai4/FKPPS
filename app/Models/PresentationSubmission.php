<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PresentationSubmission extends Model
{
    protected $table = 'presentation_submissions';
    protected $primaryKey = 'submission_id';

    // Add thesis_file and slides_file to this array
    protected $fillable = [
        'submitter_id',
        'title',
        'abstract',
        'keywords',
        'submission_type',
        'topic_area',
        'thesis_file',  // Must match the DB column name
        'slides_file',  // Must match the DB column name
        'status'
    ];

    public function files()
    {
        return $this->hasMany(PresentationFile::class, 'submission_id', 'submission_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'submitter_id', 'userID');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'submitter_id', 'userID');
    }

    // Recommended: Add relationship to evaluations for status tracking
    public function evaluations()
    {
        return $this->hasMany(Evaluation::class, 'submission_id', 'submission_id');
    }

    public function supervisorLecturer()
    {
        // This chains the relationship: Submission -> Student -> Lecturer
        return $this->student->lecturer();
    }
}
