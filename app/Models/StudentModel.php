<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table      = 'students';
    protected $primaryKey = 'id';

    // IMPORTANTE: incluir career_id
    protected $allowedFields = [
        'first_name',
        'last_name',
        'email',
        'career_id',
    ];

    protected $useTimestamps = true; // si tienes created_at y updated_at
}
