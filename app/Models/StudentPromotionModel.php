<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentPromotionModel extends Model
{
    protected $table            = 'studentPromotion';
    protected $primaryKey       = 'studPromoId';
    protected $useAutoIncrement = true;

    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'studIdRefId',
        'studPromoStmt',
        'studAcadmcYr',
        'promoStudClassId',
        'studPromotedBy',
        'studConduct',
        'studAvrge',
        'created_at',
        'updated_at'
    ];

    // Auto-manage created_at & updated_at
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
