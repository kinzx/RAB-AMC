<?php

namespace App\Models;

use CodeIgniter\Model;

class AhspComponentModel extends Model
{
    protected $table         = 'ahsp_components';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['ahsp_template_id', 'description', 'coefficient', 'unit_price'];
}
