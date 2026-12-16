<?php

namespace App\Controllers;

use App\Models\ApprovalModel;
use App\Models\RabHeaderModel;
use App\Models\RabItemModel;
use App\Services\ApprovalService;

class ApprovalController extends BaseController
{
    public function inbox(): string
    {
        $userGroups = auth()->user()->getGroups();
        $levelMap   = ['manajer' => 1, 'keuangan' => 2, 'direktur' => 3];
        $levels     = [];
        foreach ($userGroups as $g) {
            if (isset($levelMap[$g])) {
                $levels[] = $levelMap[$g];
            }
        }

        $builder = (new ApprovalModel())
            ->select('approvals.*, rab_headers.version, rab_headers.status AS rab_status, rab_headers.grand_total, rab_headers.submitted_at, projects.code AS project_code, projects.name AS project_name')
            ->join('rab_headers', 'rab_headers.id = approvals.rab_header_id')
            ->join('projects', 'projects.id = rab_headers.project_id')
            ->where('approvals.status', 'PENDING');

        if (! in_array('admin', $userGroups, true)) {
            $builder->whereIn('approvals.level', $levels ?: [0]);
        }

        return view('approvals/inbox', [
            'title' => 'Inbox Approval',
            'items' => $builder->orderBy('approvals.id', 'DESC')->findAll(),
        ]);
    }

    public function show(int $rabId): string
    {
        $rab = (new RabHeaderModel())->findWithProject($rabId);
        if (! $rab) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('approvals/show', [
            'title'     => "Review RAB v{$rab['version']} - {$rab['project_code']}",
            'rab'       => $rab,
            'items'     => (new RabItemModel())->listForHeader($rabId),
            'approvals' => (new ApprovalModel())->listForHeader($rabId),
        ]);
    }

    public function approve(int $rabId)
    {
        try {
            $note      = trim((string) $this->request->getPost('note')) ?: null;
            $newStatus = (new ApprovalService())->approve($rabId, (int) auth()->id(), auth()->user()->getGroups(), $note);
            return redirect()->to('/approvals')->with('success', "RAB disetujui. Status sekarang: {$newStatus}.");
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function reject(int $rabId)
    {
        try {
            $note = trim((string) $this->request->getPost('note'));
            (new ApprovalService())->reject($rabId, (int) auth()->id(), auth()->user()->getGroups(), $note);
            return redirect()->to('/approvals')->with('success', 'RAB ditolak dan dikembalikan ke DRAFT.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
