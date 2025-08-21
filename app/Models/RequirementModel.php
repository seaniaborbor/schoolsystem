<?php

namespace App\Models;

use CodeIgniter\Model;

class RequirementModel extends Model
{
    protected $table            = 'requirementstable';
    protected $primaryKey       = 'reqId';
    protected $allowedFields    = ['reqName','reqCost', 'reqCurrency', 'reqYear','reqClassId','requirementType'];


    protected $returnType = 'array';
}
