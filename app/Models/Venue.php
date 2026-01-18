<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venue extends Model
{
    use HasFactory;

    // Table name (optional here, but kept explicit for clarity)
    protected $table = 'venues';

    // Primary key is not the default "id"
    protected $primaryKey = 'venueid';

    // Auto-incrementing primary key
    public $incrementing = true;

    // Primary key type
    protected $keyType = 'int';

    // Mass assignable fields
    protected $fillable = [
        'name',
        'location',
        'capacity',
    ];

    /**
     * Relationships
     */

    // One venue has many schedule sessions
    public function scheduleSessions()
    {
        return $this->hasMany(ScheduleSession::class, 'venueid', 'venueID');
    }
}