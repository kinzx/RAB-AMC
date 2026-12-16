<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\VendorModel;

class VendorController extends BaseController
{
    public function index(): string
    {
        $model = new VendorModel();

        return view('master/vendors/index', [
            'title'   => 'Master Vendor',
            'vendors' => $model->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        if (! $this->validate([
            'name'    => 'required|max_length[150]',
            'type'    => 'required|in_list[kontraktor,supplier,konsultan]',
            'contact' => 'permit_empty|max_length[255]',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        (new VendorModel())->insert([
            'name'    => trim((string) $this->request->getPost('name')),
            'type'    => $this->request->getPost('type'),
            'contact' => trim((string) $this->request->getPost('contact')) ?: null,
        ]);

        return redirect()->to('/master/vendors')->with('success', 'Vendor ditambahkan.');
    }

    public function update(int $id)
    {
        if (! $this->validate([
            'name'    => 'required|max_length[150]',
            'type'    => 'required|in_list[kontraktor,supplier,konsultan]',
            'contact' => 'permit_empty|max_length[255]',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        (new VendorModel())->update($id, [
            'name'    => trim((string) $this->request->getPost('name')),
            'type'    => $this->request->getPost('type'),
            'contact' => trim((string) $this->request->getPost('contact')) ?: null,
        ]);

        return redirect()->to('/master/vendors')->with('success', 'Vendor diperbarui.');
    }

    public function delete(int $id)
    {
        try {
            (new VendorModel())->delete($id);
            return redirect()->to('/master/vendors')->with('success', 'Vendor dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/master/vendors')->with('error', 'Vendor tidak bisa dihapus karena masih dipakai.');
        }
    }
}
