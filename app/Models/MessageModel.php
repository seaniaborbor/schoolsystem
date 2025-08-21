<?php

namespace App\Models;

use CodeIgniter\Model;

class MessageModel extends Model
{
    protected $table = 'messages';            // The table name
    protected $primaryKey = 'id';             // Primary key

    protected $allowedFields = [              // Fields allowed for insert/update
        'name',
        'email',
        'subject',
        'message',
        'is_viewed'
    ];

   
}
