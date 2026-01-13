<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    // Ensure the primary key matches your migration
    protected $primaryKey = 'evaluation_id';

    protected $fillable = [
        'submission_id',
        'examiner_id',
        'status',
        'marking_data', // To store PD-01 or PV-01 results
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
}
