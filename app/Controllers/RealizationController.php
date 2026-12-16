<?php

namespace App\Controllers;

use App\Models\ChangeOrderModel;
use App\Models\ProjectModel;
use App\Models\RealizationModel;
use App\Services\AuditService;

class RealizationController extends BaseController
{
    public function index(int $projectId): string
    {
        $project = (new ProjectModel())->find($projectId);
        if (! $project) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $realizations = (new RealizationModel())
            ->where('project_id', $projectId)
            ->orderBy('period', 'DESC')
            ->findAll();

        $coModel      = new ChangeOrderModel();
        $changeOrders = [];
        foreach ($realizations as $r) {
            $changeOrders[$r['id']] = $coModel->where('realization_id', $r['id'])->findAll();
        }

        return view('projects/realizations', [
            'title'        => 'Realisasi - ' . $project['code'],
            'project'      => $project,
            'realizations' => $realizations,
            'changeOrders' => $changeOrders,
        ]);
    }

    public function store(int $projectId)
    {
        if (! $this->validate([
            'period'                => 'required|valid_date',
            'amount_spent'          => 'required|decimal|greater_than_equal_to[0]',
            'physical_progress_pct' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[100]',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $id = (new RealizationModel())->insert([
            'project_id'            => $projectId,
            'period'                => $this->request->getPost('period'),
            'amount_spent'          => (float) $this->request->getPost('amount_spent'),
            'physical_progress_pct' => (float) $this->request->getPost('physical_progress_pct'),
            'notes'                 => trim((string) $this->request->getPost('notes')) ?: null,
        ]);

        (new AuditService())->log('realization.create', 'realizations', (int) $id, null, ['project_id' => $projectId]);

        return redirect()->to('/projects/' . $projectId . '/realizations')->with('success', 'Realisasi dicatat.');
    }

    public function storeChangeOrder(int $realizationId)
    {
        if (! $this->validate([
            'code'         => 'required|max_length[50]|is_unique[change_orders.code]',
            'delta_amount' => 'required|decimal',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $id = (new ChangeOrderModel())->insert([
            'realization_id' => $realizationId,
            'code'           => trim((string) $this->request->getPost('code')),
            'delta_amount'   => (float) $this->request->getPost('delta_amount'),
            'reason'         => trim((string) $this->request->getPost('reason')) ?: null,
            'status'         => 'draft',
        ]);

        (new AuditService())->log('change_order.create', 'change_orders', (int) $id);

        return redirect()->back()->with('success', 'Change order ditambahkan.');
    }

    public function updateChangeOrderStatus(int $coId)
    {
        $status = (string) $this->request->getPost('status');
        if (! in_array($status, ['draft', 'approved', 'rejected'], true)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        (new ChangeOrderModel())->update($coId, ['status' => $status]);
        (new AuditService())->log('change_order.status', 'change_orders', $coId, null, ['status' => $status]);

        return redirect()->back()->with('success', 'Status change order diperbarui.');
    }
}
