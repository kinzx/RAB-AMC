<?php

namespace App\Controllers;

use App\Models\AttachmentModel;
use App\Models\ProjectModel;
use App\Models\RabHeaderModel;
use App\Models\UnitModel;
use App\Services\AuditService;

class ProjectController extends BaseController
{
    public function index(): string
    {
        return view('projects/index', [
            'title'    => 'Daftar Proyek',
            'projects' => (new ProjectModel())->listWithUnit(),
            'units'    => (new UnitModel())->listWithRelations(),
        ]);
    }

    public function store()
    {
        if (! $this->validate([
            'code'        => 'required|max_length[50]|is_unique[projects.code]',
            'name'        => 'required|max_length[200]',
            'unit_id'     => 'required|is_natural_no_zero',
            'fiscal_year' => 'required|integer|greater_than_equal_to[2020]',
            'type'        => 'required|in_list[konstruksi,alkes,operasional,mix]',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $id = (new ProjectModel())->insert([
            'code'        => trim((string) $this->request->getPost('code')),
            'name'        => trim((string) $this->request->getPost('name')),
            'unit_id'     => (int) $this->request->getPost('unit_id'),
            'fiscal_year' => (int) $this->request->getPost('fiscal_year'),
            'type'        => $this->request->getPost('type'),
            'status'      => 'draft',
            'created_by'  => auth()->id(),
        ]);

        (new AuditService())->log('project.create', 'projects', (int) $id, null, ['code' => $this->request->getPost('code')]);

        return redirect()->to('/projects/' . $id)->with('success', 'Proyek dibuat.');
    }

    public function show(int $id): string
    {
        $project = (new ProjectModel())->select('projects.*, units.name AS unit_name, hospitals.name AS hospital_name')
            ->join('units', 'units.id = projects.unit_id')
            ->join('hospitals', 'hospitals.id = units.hospital_id')
            ->where('projects.id', $id)
            ->first();

        if (! $project) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rabs = (new RabHeaderModel())
            ->where('project_id', $id)
            ->orderBy('version', 'DESC')
            ->findAll();

        return view('projects/show', [
            'title'       => 'Detail Proyek',
            'project'     => $project,
            'rabs'        => $rabs,
            'attachments' => (new AttachmentModel())->listForOwner('project', $id),
        ]);
    }

    public function createRab(int $projectId)
    {
        $headerModel = new RabHeaderModel();
        $maxRow      = $headerModel->selectMax('version')->where('project_id', $projectId)->first();
        $version     = ((int) ($maxRow['version'] ?? 0)) + 1;

        $rabId = $headerModel->insert([
            'project_id'      => $projectId,
            'version'         => $version,
            'status'          => 'DRAFT',
            'overhead_pct'    => (float) ($this->request->getPost('overhead_pct') ?? 0),
            'contingency_pct' => (float) ($this->request->getPost('contingency_pct') ?? 0),
            'tax_pct'         => (float) ($this->request->getPost('tax_pct') ?? 11),
            'notes'           => trim((string) $this->request->getPost('notes')) ?: null,
            'created_by'      => auth()->id(),
        ]);

        (new AuditService())->log('rab.create', 'rab_headers', (int) $rabId, null, ['project_id' => $projectId, 'version' => $version]);

        return redirect()->to('/rab/' . $rabId)->with('success', "RAB v{$version} dibuat.");
    }
}
