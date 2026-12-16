<?php

namespace App\Controllers;

use App\Models\ApprovalModel;
use App\Models\CategoryModel;
use App\Models\RabHeaderModel;
use App\Models\RabItemModel;

class ReportController extends BaseController
{
    public function index(): string
    {
        $rabs = (new RabHeaderModel())
            ->select('rab_headers.*, projects.code AS project_code, projects.name AS project_name, projects.fiscal_year, units.name AS unit_name')
            ->join('projects', 'projects.id = rab_headers.project_id')
            ->join('units', 'units.id = projects.unit_id')
            ->orderBy('rab_headers.id', 'DESC')
            ->findAll();

        return view('reports/index', [
            'title' => 'Laporan RAB',
            'rabs'  => $rabs,
        ]);
    }

    public function rab(int $rabId): string
    {
        $header = (new RabHeaderModel())->findWithProject($rabId);
        if (! $header) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('rab/show', [
            'title'      => "Laporan RAB v{$header['version']} - {$header['project_code']}",
            'rab'        => $header,
            'items'      => (new RabItemModel())->listForHeader($rabId),
            'approvals'  => (new ApprovalModel())->listForHeader($rabId),
            'categories' => (new CategoryModel())->orderBy('code', 'ASC')->findAll(),
            'priceItems' => [],
            'readOnly'   => true,
        ]);
    }
}
