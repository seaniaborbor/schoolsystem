<?php

namespace App\Models;

use CodeIgniter\Model;

class PinModel extends Model
{
    protected $table            = 'sitesetting';
    protected $primaryKey       = 'pinId';
    protected $allowedFields    = ["pin"];


    protected $returnType = 'array';
}
