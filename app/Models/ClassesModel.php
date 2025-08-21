<?php

namespace App\Models;

use CodeIgniter\Model;

class ClassesModel extends Model
{
    protected $table      = 'gradeclasses';
    protected $primaryKey = 'classId';
    protected $allowedFields = ['className', 'classDescription'];
    
}