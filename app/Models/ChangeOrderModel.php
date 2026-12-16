<?php

namespace App\Models;

use CodeIgniter\Model;

class ChangeOrderModel extends Model
{
    protected $table         = 'change_orders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['realization_id', 'code', 'delta_amount', 'reason', 'status'];
}
