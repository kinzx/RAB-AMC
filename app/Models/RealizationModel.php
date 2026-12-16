<?php

namespace App\Models;

use CodeIgniter\Model;

class RealizationModel extends Model
{
    protected $table         = 'realizations';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['project_id', 'period', 'amount_spent', 'physical_progress_pct', 'notes'];
}
