<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PresentationSubmission extends Model
{
    protected $table = 'presentation_submissions';
    protected $primaryKey = 'submission_id'; // Explicitly define the PK
    protected $fillable = ['submitter_id', 'title', 'abstract', 'keywords', 'submission_type', 'topic_area', 'status'];

    // Relationship to files
    public function files()
    {
        return $this->hasMany(PresentationFile::class, 'submission_id', 'submission_id');
    }

    // Relationship to user/student
    public function user()
    {
        return $this->belongsTo(User::class, 'submitter_id', 'userID');
    }

    public function student()
    {
        // submitter_id links back to the user/student table [cite: 5]
        return $this->belongsTo(Student::class, 'submitter_id', 'userID');
    }
}
