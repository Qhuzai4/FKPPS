<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Department extends Model
{
    use HasFactory;

    // Table name as defined in your migration
    protected $table = 'departments';

    // Primary key as defined in SDD 2.2.5 [cite: 215]
    protected $primaryKey = 'departmentID';

    // The attributes that are mass assignable
    protected $fillable = [
        'departmentCode', // e.g., "SE", "CN" [cite: 215]
        'departmentName'  // e.g., "Software Engineering" [cite: 215]
    ];

    /**
     * Relationship: A department can have many lecturers.
     */
    public function lecturers()
    {
        return $this->hasMany(Lecturer::class, 'departmentID', 'departmentID');
    }
}
