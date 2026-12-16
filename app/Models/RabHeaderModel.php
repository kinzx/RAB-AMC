<?php

namespace App\Models;

use CodeIgniter\Model;

class RabHeaderModel extends Model
{
    protected $table         = 'rab_headers';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'project_id', 'version', 'status', 'subtotal',
        'overhead_pct', 'overhead_amt', 'contingency_pct', 'contingency_amt',
        'tax_pct', 'tax_amt', 'grand_total', 'notes',
        'created_by', 'submitted_at', 'approved_at',
    ];

    public function findWithProject(int $id): ?array
    {
        return $this->select('rab_headers.*, projects.code AS project_code, projects.name AS project_name, projects.fiscal_year, projects.type AS project_type, units.name AS unit_name, hospitals.name AS hospital_name')
            ->join('projects', 'projects.id = rab_headers.project_id')
            ->join('units', 'units.id = projects.unit_id')
            ->join('hospitals', 'hospitals.id = units.hospital_id')
            ->where('rab_headers.id', $id)
            ->first();
    }
}
