<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PresentationFile extends Model
{
    protected $table = 'presentation_files';
    protected $primaryKey = 'file_id'; // Explicitly define the PK
    protected $fillable = ['submission_id', 'file_name', 'file_path', 'file_type', 'file_size_kb'];
}
