<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['parent_id', 'code', 'name', 'group'];

    public function listWithParent(): array
    {
        return $this->select('categories.*, parent.name AS parent_name')
            ->join('categories AS parent', 'parent.id = categories.parent_id', 'left')
            ->orderBy('categories.group', 'ASC')
            ->orderBy('categories.code', 'ASC')
            ->findAll();
    }
}
