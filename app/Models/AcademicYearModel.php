<?php

namespace App\Models;

use CodeIgniter\Model;

class AcademicYearModel extends Model
{
    protected $table            = 'academicyeartable';
    protected $primaryKey       = 'academicYearId';
    protected $allowedFields    = ['academicYear'];


    protected $returnType = 'array';
}
