<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'userID'; // Matches your SDD
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'username',
        'temp_password',
        'new_password',
        'role',
        'account_status',
        'is_first_login'
    ];

    protected $hidden = ['temp_password', 'new_password', 'remember_token'];

    // Use temp_password or new_password as the actual password for Laravel Auth
    public function getAuthPassword()
    {
        return $this->new_password ?? $this->temp_password;
    }

    // Relationship to Student profile
    public function student()
    {
        // Important: Specify 'userID' as both the foreign key and local key
        return $this->hasOne(Student::class, 'userID', 'userID');
    }

    // Relationship to Lecturer profile
    public function lecturer()
    {
        return $this->hasOne(Lecturer::class, 'userID', 'userID');
    }
}
