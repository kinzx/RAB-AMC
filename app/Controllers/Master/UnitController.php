<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\HospitalModel;
use App\Models\UnitModel;

class UnitController extends BaseController
{
    public function index(): string
    {
        $unitModel     = new UnitModel();
        $hospitalModel = new HospitalModel();

        return view('master/units/index', [
            'title'     => 'Master Unit',
            'units'     => $unitModel->listWithRelations(),
            'hospitals' => $hospitalModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        if (! $this->validate([
            'hospital_id' => 'required|is_natural_no_zero',
            'code'        => 'required|max_length[50]',
            'name'        => 'required|max_length[150]',
            'type'        => 'required|in_list[gedung,lantai,ruang]',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        (new UnitModel())->insert([
            'hospital_id' => (int) $this->request->getPost('hospital_id'),
            'parent_id'   => $this->request->getPost('parent_id') ?: null,
            'code'        => trim((string) $this->request->getPost('code')),
            'name'        => trim((string) $this->request->getPost('name')),
            'type'        => $this->request->getPost('type'),
        ]);

        return redirect()->to('/master/units')->with('success', 'Unit ditambahkan.');
    }

    public function update(int $id)
    {
        if (! $this->validate([
            'hospital_id' => 'required|is_natural_no_zero',
            'code'        => 'required|max_length[50]',
            'name'        => 'required|max_length[150]',
            'type'        => 'required|in_list[gedung,lantai,ruang]',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $parentId = $this->request->getPost('parent_id') ?: null;
        if ((int) $parentId === $id) {
            return redirect()->back()->with('error', 'Parent tidak boleh diri sendiri.');
        }

        (new UnitModel())->update($id, [
            'hospital_id' => (int) $this->request->getPost('hospital_id'),
            'parent_id'   => $parentId,
            'code'        => trim((string) $this->request->getPost('code')),
            'name'        => trim((string) $this->request->getPost('name')),
            'type'        => $this->request->getPost('type'),
        ]);

        return redirect()->to('/master/units')->with('success', 'Unit diperbarui.');
    }

    public function delete(int $id)
    {
        try {
            (new UnitModel())->delete($id);
            return redirect()->to('/master/units')->with('success', 'Unit dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/master/units')->with('error', 'Unit tidak bisa dihapus karena masih dipakai.');
        }
    }
}
