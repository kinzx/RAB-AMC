<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectModel extends Model
{
    protected $table         = 'projects';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['code', 'name', 'unit_id', 'fiscal_year', 'type', 'status', 'created_by'];

    public function listWithUnit(): array
    {
        return $this->select('projects.*, units.name AS unit_name, units.code AS unit_code, hospitals.name AS hospital_name')
            ->join('units', 'units.id = projects.unit_id')
            ->join('hospitals', 'hospitals.id = units.hospital_id')
            ->orderBy('projects.id', 'DESC')
            ->findAll();
    }
}
