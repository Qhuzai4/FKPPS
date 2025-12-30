<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostgraduateManager extends Model
{
    protected $table = 'postgraduate_managers';
    protected $primaryKey = 'managerID';
    protected $fillable = ['userID', 'managerName', 'managerEmail'];

    public function user()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }
}
