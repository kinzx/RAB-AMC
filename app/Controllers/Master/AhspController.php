<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\AhspComponentModel;
use App\Models\AhspTemplateModel;
use App\Models\CategoryModel;

class AhspController extends BaseController
{
    public function index(): string
    {
        return view('master/ahsp/index', [
            'title'      => 'Master AHSP',
            'templates'  => (new AhspTemplateModel())->listWithCategory(),
            'categories' => (new CategoryModel())->orderBy('code', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        if (! $this->validate([
            'category_id' => 'required|is_natural_no_zero',
            'code'        => 'required|max_length[50]|is_unique[ahsp_templates.code]',
            'name'        => 'required|max_length[200]',
            'unit'        => 'required|max_length[30]',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $id = (new AhspTemplateModel())->insert([
            'category_id'     => (int) $this->request->getPost('category_id'),
            'code'            => trim((string) $this->request->getPost('code')),
            'name'            => trim((string) $this->request->getPost('name')),
            'unit'            => trim((string) $this->request->getPost('unit')),
            'total_unit_cost' => 0,
        ]);

        return redirect()->to('/master/ahsp/' . $id)->with('success', 'Template AHSP dibuat. Tambahkan komponen.');
    }

    public function show(int $id): string
    {
        $template = (new AhspTemplateModel())
            ->select('ahsp_templates.*, categories.name AS category_name')
            ->join('categories', 'categories.id = ahsp_templates.category_id')
            ->where('ahsp_templates.id', $id)
            ->first();

        if (! $template) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $components = (new AhspComponentModel())->where('ahsp_template_id', $id)->findAll();

        return view('master/ahsp/show', [
            'title'      => 'Detail AHSP - ' . $template['code'],
            'template'   => $template,
            'components' => $components,
        ]);
    }

    public function addComponent(int $id)
    {
        if (! $this->validate([
            'description' => 'required|max_length[200]',
            'coefficient' => 'required|decimal|greater_than[0]',
            'unit_price'  => 'required|decimal|greater_than_equal_to[0]',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        (new AhspComponentModel())->insert([
            'ahsp_template_id' => $id,
            'description'      => trim((string) $this->request->getPost('description')),
            'coefficient'      => (float) $this->request->getPost('coefficient'),
            'unit_price'       => (float) $this->request->getPost('unit_price'),
        ]);

        $this->recalculateTemplate($id);

        return redirect()->to('/master/ahsp/' . $id)->with('success', 'Komponen AHSP ditambahkan.');
    }

    public function deleteComponent(int $componentId)
    {
        $compModel = new AhspComponentModel();
        $comp      = $compModel->find($componentId);
        if (! $comp) {
            return redirect()->back()->with('error', 'Komponen tidak ditemukan.');
        }

        $templateId = (int) $comp['ahsp_template_id'];
        $compModel->delete($componentId);
        $this->recalculateTemplate($templateId);

        return redirect()->to('/master/ahsp/' . $templateId)->with('success', 'Komponen dihapus.');
    }

    public function delete(int $id)
    {
        try {
            (new AhspTemplateModel())->delete($id);
            return redirect()->to('/master/ahsp')->with('success', 'Template AHSP dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/master/ahsp')->with('error', 'Template tidak bisa dihapus karena masih dipakai.');
        }
    }

    private function recalculateTemplate(int $templateId): void
    {
        $components = (new AhspComponentModel())->where('ahsp_template_id', $templateId)->findAll();
        $total      = 0.0;
        foreach ($components as $c) {
            $total += (float) $c['coefficient'] * (float) $c['unit_price'];
        }
        (new AhspTemplateModel())->update($templateId, ['total_unit_cost' => round($total, 2)]);
    }
}
