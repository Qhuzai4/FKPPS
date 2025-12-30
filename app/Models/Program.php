<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Program extends Model
{
    use HasFactory;

    // Table name as defined in your migration
    protected $table = 'programs';

    // Primary key as defined in SDD 2.2.4 [cite: 213]
    protected $primaryKey = 'programID';

    // The attributes that are mass assignable
    protected $fillable = [
        'programCode', // e.g., "BCS", "MCS" [cite: 213]
        'programName'  // e.g., "Master of Computer Science" [cite: 213]
    ];

    /**
     * Relationship: A program can have many students.
     */
    public function students()
    {
        return $this->hasMany(Student::class, 'programID', 'programID');
    }
}
