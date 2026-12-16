<?php

namespace App\Controllers;

use App\Models\ProjectModel;
use App\Models\RabHeaderModel;

class Home extends BaseController
{
    public function index(): string
    {
        $projectModel = new ProjectModel();
        $rabModel     = new RabHeaderModel();

        $lockedTotalRow = $rabModel->selectSum('grand_total')->where('status', 'LOCKED')->first();

        return view('dashboard/index', [
            'title'         => 'Dashboard',
            'totalProjects' => $projectModel->countAllResults(),
            'draftRabs'     => (new RabHeaderModel())->where('status', 'DRAFT')->countAllResults(),
            'pendingRabs'   => (new RabHeaderModel())->whereIn('status', ['SUBMITTED', 'REVIEW_L1', 'REVIEW_L2', 'REVIEW_L3'])->countAllResults(),
            'lockedRabs'    => (new RabHeaderModel())->where('status', 'LOCKED')->countAllResults(),
            'lockedTotal'   => (float) ($lockedTotalRow['grand_total'] ?? 0),
        ]);
    }
}
