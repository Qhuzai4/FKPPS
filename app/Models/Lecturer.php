<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Lecturer extends Model
{
    use Notifiable;
    protected $table = 'lecturers';
    protected $primaryKey = 'lecturerID';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'lecturerID',
        'userID',
        'departmentID',
        'lecturerName',
        'lecturerEmail',
        'lecturerType',
        'expertise'
    ];

    // Relationship to Department
    public function department()
    {
        return $this->belongsTo(Department::class, 'departmentID', 'departmentID');
    }

    // Relationship to Students
    public function students()
    {
        return $this->hasMany(Student::class, 'lecturerID', 'lecturerID');
    }

    // Relationship to User
    public function user()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }

    //Relationship to schedule session
    public function schedules()
    {
        return $this->hasMany(ScheduleSession::class);
    }

     // New: Many-to-Many with schedule sessions
    public function sessions()
    {
        return $this->belongsToMany(ScheduleSession::class, 'session_lecturer', 'lecturerid', 'sessionid')
                    ->withPivot('role')
                    ->withTimestamps();
    }


}
