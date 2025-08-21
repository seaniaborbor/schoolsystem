<?php 
namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table      = 'payments';       // Table name
    protected $primaryKey = 'pmtId';          // Primary key

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';     // Or 'object'
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'pmtAmt',
        'pmtStudId',
        'pmtStudAmt',
        'pmtReqId',
        'pmtRecBy',
        'pmtEditedBy',
        'pmtRecDate',
        'pmtEditedAt'
    ];

    protected $useTimestamps = false;          // Set to true if using created_at, updated_at
    protected $createdField  = 'pmtRecDate';
    protected $updatedField  = 'pmtEditedAt';

    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;
}
