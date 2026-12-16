<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    public function index(): string
    {
        $model = new CategoryModel();

        return view('master/categories/index', [
            'title'      => 'Master Kategori',
            'categories' => $model->listWithParent(),
        ]);
    }

    public function store()
    {
        if (! $this->validate([
            'code'  => 'required|max_length[50]|is_unique[categories.code]',
            'name'  => 'required|max_length[150]',
            'group' => 'required|in_list[sipil,arsitektur,mep,gas_medis,alkes,it,lain]',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        (new CategoryModel())->insert([
            'parent_id' => $this->request->getPost('parent_id') ?: null,
            'code'      => trim((string) $this->request->getPost('code')),
            'name'      => trim((string) $this->request->getPost('name')),
            'group'     => $this->request->getPost('group'),
        ]);

        return redirect()->to('/master/categories')->with('success', 'Kategori ditambahkan.');
    }

    public function update(int $id)
    {
        if (! $this->validate([
            'code'  => "required|max_length[50]|is_unique[categories.code,id,{$id}]",
            'name'  => 'required|max_length[150]',
            'group' => 'required|in_list[sipil,arsitektur,mep,gas_medis,alkes,it,lain]',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $parentId = $this->request->getPost('parent_id') ?: null;
        if ((int) $parentId === $id) {
            return redirect()->back()->with('error', 'Parent tidak boleh diri sendiri.');
        }

        (new CategoryModel())->update($id, [
            'parent_id' => $parentId,
            'code'      => trim((string) $this->request->getPost('code')),
            'name'      => trim((string) $this->request->getPost('name')),
            'group'     => $this->request->getPost('group'),
        ]);

        return redirect()->to('/master/categories')->with('success', 'Kategori diperbarui.');
    }

    public function delete(int $id)
    {
        try {
            (new CategoryModel())->delete($id);
            return redirect()->to('/master/categories')->with('success', 'Kategori dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/master/categories')->with('error', 'Kategori tidak bisa dihapus karena masih dipakai.');
        }
    }
}
