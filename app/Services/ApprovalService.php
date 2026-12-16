<?php

namespace App\Services;

use App\Models\ApprovalModel;
use App\Models\RabHeaderModel;
use App\Models\RabItemModel;
use Config\Database;

class ApprovalService
{
    private const LEVEL_ROLES = [
        1 => 'manajer',
        2 => 'keuangan',
        3 => 'direktur',
    ];

    public function __construct(private readonly AuditService $audit = new AuditService())
    {
    }

    public function submit(int $rabHeaderId, int $userId): void
    {
        $headerModel   = new RabHeaderModel();
        $itemModel     = new RabItemModel();
        $approvalModel = new ApprovalModel();

        $header = $headerModel->find($rabHeaderId);
        if (! $header || ! in_array($header['status'], ['DRAFT', 'REJECTED'], true)) {
            throw new \RuntimeException('Hanya RAB berstatus DRAFT yang dapat diajukan.');
        }

        if ($itemModel->where('rab_header_id', $rabHeaderId)->countAllResults() === 0) {
            throw new \RuntimeException('RAB harus memiliki minimal 1 item sebelum diajukan.');
        }

        $db = Database::connect();
        $db->transStart();

        $headerModel->update($rabHeaderId, [
            'status'       => 'SUBMITTED',
            'submitted_at' => date('Y-m-d H:i:s'),
        ]);

        $approvalModel->insert([
            'rab_header_id' => $rabHeaderId,
            'level'         => 1,
            'approver_id'   => null,
            'status'        => 'PENDING',
        ]);

        $db->transComplete();

        $this->audit->log('rab.submit', 'rab_headers', $rabHeaderId, ['status' => $header['status']], ['status' => 'SUBMITTED', 'by' => $userId]);
        $this->notifyGroup('manajer', "RAB #{$rabHeaderId} Menunggu Approval L1", 'Silakan review RAB melalui menu Inbox Approval.');
    }

    public function approve(int $rabHeaderId, int $userId, array $userGroups, ?string $note = null): string
    {
        $headerModel   = new RabHeaderModel();
        $approvalModel = new ApprovalModel();

        $header = $headerModel->find($rabHeaderId);
        if (! $header) {
            throw new \RuntimeException('RAB tidak ditemukan.');
        }

        $pending = $approvalModel
            ->where('rab_header_id', $rabHeaderId)
            ->where('status', 'PENDING')
            ->orderBy('level', 'ASC')
            ->first();

        if (! $pending) {
            throw new \RuntimeException('Tidak ada antrian approval aktif.');
        }

        $level        = (int) $pending['level'];
        $requiredRole = self::LEVEL_ROLES[$level] ?? null;
        if ($requiredRole && ! in_array($requiredRole, $userGroups, true) && ! in_array('admin', $userGroups, true)) {
            throw new \RuntimeException("Approval level {$level} hanya untuk role {$requiredRole}.");
        }

        $now       = date('Y-m-d H:i:s');
        $nextLevel = $level + 1;
        $newStatus = $nextLevel <= 3 ? "REVIEW_L{$nextLevel}" : 'LOCKED';

        $db = Database::connect();
        $db->transStart();

        $approvalModel->update($pending['id'], [
            'approver_id' => $userId,
            'status'      => 'APPROVED',
            'note'        => $note,
            'acted_at'    => $now,
        ]);

        if ($nextLevel <= 3) {
            $approvalModel->insert([
                'rab_header_id' => $rabHeaderId,
                'level'         => $nextLevel,
                'approver_id'   => null,
                'status'        => 'PENDING',
            ]);
            $headerModel->update($rabHeaderId, ['status' => $newStatus]);
        } else {
            $headerModel->update($rabHeaderId, [
                'status'      => 'LOCKED',
                'approved_at' => $now,
            ]);
        }

        $db->transComplete();

        $this->audit->log('rab.approve_l' . $level, 'rab_headers', $rabHeaderId, ['status' => $header['status']], ['status' => $newStatus, 'note' => $note]);

        if ($nextLevel <= 3 && isset(self::LEVEL_ROLES[$nextLevel])) {
            $this->notifyGroup(self::LEVEL_ROLES[$nextLevel], "RAB #{$rabHeaderId} Menunggu Approval L{$nextLevel}", 'Silakan review RAB melalui menu Inbox Approval.');
        } else {
            $this->notifyUser((int) $header['created_by'], "RAB #{$rabHeaderId} Disetujui (LOCKED)", 'RAB telah disetujui final oleh Direktur.');
        }

        return $newStatus;
    }

    public function reject(int $rabHeaderId, int $userId, array $userGroups, string $note): void
    {
        if (trim($note) === '') {
            throw new \RuntimeException('Catatan penolakan wajib diisi.');
        }

        $headerModel   = new RabHeaderModel();
        $approvalModel = new ApprovalModel();

        $header  = $headerModel->find($rabHeaderId);
        $pending = $approvalModel
            ->where('rab_header_id', $rabHeaderId)
            ->where('status', 'PENDING')
            ->orderBy('level', 'ASC')
            ->first();

        if (! $header || ! $pending) {
            throw new \RuntimeException('Tidak ada antrian approval aktif.');
        }

        $level        = (int) $pending['level'];
        $requiredRole = self::LEVEL_ROLES[$level] ?? null;
        if ($requiredRole && ! in_array($requiredRole, $userGroups, true) && ! in_array('admin', $userGroups, true)) {
            throw new \RuntimeException("Approval level {$level} hanya untuk role {$requiredRole}.");
        }

        $db = Database::connect();
        $db->transStart();

        $approvalModel->update($pending['id'], [
            'approver_id' => $userId,
            'status'      => 'REJECTED',
            'note'        => $note,
            'acted_at'    => date('Y-m-d H:i:s'),
        ]);

        $headerModel->update($rabHeaderId, ['status' => 'DRAFT']);

        $db->transComplete();

        $this->audit->log('rab.reject_l' . $level, 'rab_headers', $rabHeaderId, ['status' => $header['status']], ['status' => 'DRAFT', 'note' => $note]);
        $this->notifyUser((int) $header['created_by'], "RAB #{$rabHeaderId} Ditolak (L{$level})", "Catatan: {$note}");
    }

    public function revise(int $rabHeaderId, int $userId): int
    {
        $headerModel = new RabHeaderModel();
        $itemModel   = new RabItemModel();

        $source = $headerModel->find($rabHeaderId);
        if (! $source || $source['status'] !== 'LOCKED') {
            throw new \RuntimeException('Hanya RAB berstatus LOCKED yang bisa direvisi.');
        }

        $maxRow     = $headerModel->selectMax('version')->where('project_id', $source['project_id'])->first();
        $newVersion = ((int) ($maxRow['version'] ?? $source['version'])) + 1;

        $db = Database::connect();
        $db->transStart();

        $newHeaderId = $headerModel->insert([
            'project_id'      => $source['project_id'],
            'version'         => $newVersion,
            'status'          => 'DRAFT',
            'subtotal'        => $source['subtotal'],
            'overhead_pct'    => $source['overhead_pct'],
            'overhead_amt'    => $source['overhead_amt'],
            'contingency_pct' => $source['contingency_pct'],
            'contingency_amt' => $source['contingency_amt'],
            'tax_pct'         => $source['tax_pct'],
            'tax_amt'         => $source['tax_amt'],
            'grand_total'     => $source['grand_total'],
            'notes'           => $source['notes'],
            'created_by'      => $userId,
            'submitted_at'    => null,
            'approved_at'     => null,
        ]);

        $items = $itemModel->where('rab_header_id', $rabHeaderId)->findAll();
        foreach ($items as $item) {
            $itemModel->insert([
                'rab_header_id'    => $newHeaderId,
                'category_id'      => $item['category_id'],
                'price_item_id'    => $item['price_item_id'],
                'ahsp_template_id' => $item['ahsp_template_id'],
                'description'      => $item['description'],
                'volume'           => $item['volume'],
                'unit'             => $item['unit'],
                'unit_price'       => $item['unit_price'],
                'subtotal'         => $item['subtotal'],
                'sort_order'       => $item['sort_order'],
            ]);
        }

        $db->transComplete();

        $this->audit->log('rab.revise', 'rab_headers', (int) $newHeaderId, ['from_version' => $source['version']], ['version' => $newVersion]);

        return (int) $newHeaderId;
    }

    private function notifyGroup(string $group, string $subject, string $message): void
    {
        if (config('Email')->fromEmail === '') {
            return;
        }

        $users = auth()->getProvider()
            ->join('auth_groups_users', 'auth_groups_users.user_id = users.id')
            ->where('auth_groups_users.group', $group)
            ->findAll();

        foreach ($users as $u) {
            if (! empty($u->email)) {
                $this->sendMail($u->email, $subject, $message);
            }
        }
    }

    private function notifyUser(int $userId, string $subject, string $message): void
    {
        if (config('Email')->fromEmail === '') {
            return;
        }

        $user = auth()->getProvider()->findById($userId);
        if ($user && ! empty($user->email)) {
            $this->sendMail($user->email, $subject, $message);
        }
    }

    private function sendMail(string $to, string $subject, string $message): void
    {
        try {
            $email = service('email');
            $email->setTo($to);
            $email->setSubject($subject);
            $email->setMessage($message);
            $email->send();
        } catch (\Throwable $e) {
            log_message('warning', 'Email notification failed: ' . $e->getMessage());
        }
    }
}
