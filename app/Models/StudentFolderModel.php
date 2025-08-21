<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentFolderModel extends Model
{
    protected $table            = 'studentfolder';
    protected $primaryKey       = 'fileId';

    protected $allowedFields    = [
        'fileContent',
        'fileStudId',
        'fileContentCreatedBy',
        'fileCreatedAt',
        'fileLastModifiedAt'
    ];

    protected $useTimestamps    = false; // Change to true if using created_at/updated_at naming
    protected $returnType       = 'array'; // or 'object' based on preference
}
