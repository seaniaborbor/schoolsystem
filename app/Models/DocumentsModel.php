<?php namespace App\Models;

use CodeIgniter\Model;

class DocumentsModel extends Model
{
    protected $table = 'documents_table';
    protected $primaryKey = 'docId';
    protected $allowedFields = ['docTitle', 'docAccessbility', 'docDescription', 'docFile', 'docUploadedBy'];
    protected $useTimestamps = false;
    
    protected $beforeInsert = ['setCreatedAt'];
    
    protected function setCreatedAt(array $data)
    {
        $data['data']['docCreatedAt'] = date('Y-m-d H:i:s');
        return $data;
    }
}