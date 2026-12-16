<?php

namespace App\Models;

use CodeIgniter\Model;

class AhspTemplateModel extends Model
{
    protected $table         = 'ahsp_templates';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['category_id', 'code', 'name', 'unit', 'total_unit_cost'];

    public function listWithCategory(): array
    {
        return $this->select('ahsp_templates.*, categories.code AS category_code, categories.name AS category_name')
            ->join('categories', 'categories.id = ahsp_templates.category_id')
            ->orderBy('ahsp_templates.code', 'ASC')
            ->findAll();
    }
}
