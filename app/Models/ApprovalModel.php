<?php

namespace App\Models;

use CodeIgniter\Model;

class ApprovalModel extends Model
{
    protected $table         = 'approvals';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['rab_header_id', 'level', 'approver_id', 'status', 'note', 'acted_at'];

    public function listForHeader(int $rabHeaderId): array
    {
        return $this->select('approvals.*, users.username AS approver_name')
            ->join('users', 'users.id = approvals.approver_id', 'left')
            ->where('rab_header_id', $rabHeaderId)
            ->orderBy('level', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
