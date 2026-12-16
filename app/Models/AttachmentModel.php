<?php

namespace App\Models;

use CodeIgniter\Model;

class AttachmentModel extends Model
{
    protected $table         = 'attachments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['owner_type', 'owner_id', 'path', 'mime', 'uploaded_by', 'created_at'];

    public function listForOwner(string $ownerType, int $ownerId): array
    {
        return $this->select('attachments.*, users.username AS uploader_name')
            ->join('users', 'users.id = attachments.uploaded_by', 'left')
            ->where('owner_type', $ownerType)
            ->where('owner_id', $ownerId)
            ->orderBy('attachments.id', 'DESC')
            ->findAll();
    }
}
