<?php namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table = 'students_table';
    protected $primaryKey = 'studentId';
    
    protected $allowedFields = [
        'studentName',
        'studentGender',
        'studentDob',
        'studNationality',
        'studCountyOfOrign',
        'studTribe',
        'studCurrentAddress',
        'studClass',
        'studAcademicYear',
        'studParentGuardName',
        'studParentGuardPhone',
        'studParentGuardEmail',
        'studActivityChoice',
        'studentProfilePic',
        'studentApplicationFile',
        'studentEnrollentStatus',
        'studEnrolCategory',
        'studentRefId',
        'studCreatedAt',
        'studUpdatedAt',
        'studCreatedBy',
        'studUpdatedBy',
    ];
    
    protected $useTimestamps = false;
    protected $beforeInsert = ['generateRefId'];
    
    protected function generateRefId(array $data)
    {
        $data['data']['studentRefId'] = date('y').'-' . strtoupper(bin2hex(random_bytes(4)));
        return $data;
    }
    
    public function getStudents($status = null)
    {
        if ($status) {
            return $this->where('studentStatus', $status)->findAll();
        }
        return $this->findAll();
    }
}
