<?php

namespace App\Models;

use CodeIgniter\Model;

class UnitModel extends Model
{
    protected $table         = 'units';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['hospital_id', 'parent_id', 'code', 'name', 'type'];

    public function listWithRelations(): array
    {
        return $this->select('units.*, hospitals.name AS hospital_name, parent.name AS parent_name')
            ->join('hospitals', 'hospitals.id = units.hospital_id')
            ->join('units AS parent', 'parent.id = units.parent_id', 'left')
            ->orderBy('units.hospital_id', 'ASC')
            ->orderBy('units.code', 'ASC')
            ->findAll();
    }
}
