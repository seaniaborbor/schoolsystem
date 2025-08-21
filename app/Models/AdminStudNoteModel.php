<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminStudNoteModel extends Model
{
    protected $table      = 'note_table';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'applicantIdNum',
        'noteContent',
        'noteCreatedBy',
        'noteCreatedAt'
    ];

    protected $useTimestamps = false;
}
