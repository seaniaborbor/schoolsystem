<?php

namespace App\Models;

use CodeIgniter\Model;

class StaffModel extends Model
{
    protected $table      = 'staff';
    protected $primaryKey = 'id';
    protected $allowedFields = [
    'fullName',
    'staffCategory',
    'qualification',
    'email',
    'position',
    'staff_phone',
    'staffStatus',
    'posCategory',
    'profileSummary',
    'profileImg'
];
    
}