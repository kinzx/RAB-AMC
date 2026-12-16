<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\PriceItemHistoryModel;
use App\Models\PriceItemModel;
use App\Models\VendorModel;
use App\Services\AuditService;
use Config\Database;
use PhpOffice\PhpSpreadsheet\IOFactory;

class PriceItemController extends BaseController
{
    public function index(): string
    {
        return view('master/price_items/index', [
            'title'      => 'Master Item Harga',
            'items'      => (new PriceItemModel())->listWithRelations(),
            'categories' => (new CategoryModel())->orderBy('code', 'ASC')->findAll(),
            'vendors'    => (new VendorModel())->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        if (! $this->validate([
            'category_id' => 'required|is_natural_no_zero',
            'code'        => 'required|max_length[50]|is_unique[price_items.code]',
            'name'        => 'required|max_length[200]',
            'unit'        => 'required|max_length[30]',
            'base_price'  => 'required|decimal|greater_than_equal_to[0]',
            'source'      => 'required|in_list[internal,vendor,ahsp]',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $price = (float) $this->request->getPost('base_price');
        $db    = Database::connect();
        $db->transStart();

        $itemId = (new PriceItemModel())->insert([
            'category_id' => (int) $this->request->getPost('category_id'),
            'vendor_id'   => $this->request->getPost('vendor_id') ?: null,
            'code'        => trim((string) $this->request->getPost('code')),
            'name'        => trim((string) $this->request->getPost('name')),
            'unit'        => trim((string) $this->request->getPost('unit')),
            'base_price'  => $price,
            'valid_from'  => $this->request->getPost('valid_from') ?: null,
            'valid_to'    => $this->request->getPost('valid_to') ?: null,
            'source'      => $this->request->getPost('source'),
        ]);

        (new PriceItemHistoryModel())->insert([
            'price_item_id' => $itemId,
            'old_price'     => 0,
            'new_price'     => $price,
            'changed_at'    => date('Y-m-d H:i:s'),
            'changed_by'    => auth()->id(),
        ]);

        $db->transComplete();
        (new AuditService())->log('price_item.create', 'price_items', (int) $itemId, null, ['base_price' => $price]);

        return redirect()->to('/master/price-items')->with('success', 'Item harga ditambahkan.');
    }

    public function update(int $id)
    {
        $model = new PriceItemModel();
        $old   = $model->find($id);
        if (! $old) {
            return redirect()->to('/master/price-items')->with('error', 'Item tidak ditemukan.');
        }

        if (! $this->validate([
            'category_id' => 'required|is_natural_no_zero',
            'code'        => "required|max_length[50]|is_unique[price_items.code,id,{$id}]",
            'name'        => 'required|max_length[200]',
            'unit'        => 'required|max_length[30]',
            'base_price'  => 'required|decimal|greater_than_equal_to[0]',
            'source'      => 'required|in_list[internal,vendor,ahsp]',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $newPrice = (float) $this->request->getPost('base_price');
        $oldPrice = (float) $old['base_price'];

        $db = Database::connect();
        $db->transStart();

        $model->update($id, [
            'category_id' => (int) $this->request->getPost('category_id'),
            'vendor_id'   => $this->request->getPost('vendor_id') ?: null,
            'code'        => trim((string) $this->request->getPost('code')),
            'name'        => trim((string) $this->request->getPost('name')),
            'unit'        => trim((string) $this->request->getPost('unit')),
            'base_price'  => $newPrice,
            'valid_from'  => $this->request->getPost('valid_from') ?: null,
            'valid_to'    => $this->request->getPost('valid_to') ?: null,
            'source'      => $this->request->getPost('source'),
        ]);

        if ($newPrice !== $oldPrice) {
            (new PriceItemHistoryModel())->insert([
                'price_item_id' => $id,
                'old_price'     => $oldPrice,
                'new_price'     => $newPrice,
                'changed_at'    => date('Y-m-d H:i:s'),
                'changed_by'    => auth()->id(),
            ]);
        }

        $db->transComplete();
        (new AuditService())->log('price_item.update', 'price_items', $id, ['base_price' => $oldPrice], ['base_price' => $newPrice]);

        return redirect()->to('/master/price-items')->with('success', 'Item harga diperbarui.');
    }

    public function delete(int $id)
    {
        try {
            (new PriceItemModel())->delete($id);
            (new AuditService())->log('price_item.delete', 'price_items', $id);
            return redirect()->to('/master/price-items')->with('success', 'Item harga dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/master/price-items')->with('error', 'Item tidak bisa dihapus karena masih dipakai.');
        }
    }

    public function histories(int $id)
    {
        return $this->response->setJSON((new PriceItemHistoryModel())->listForItem($id));
    }

    public function import()
    {
        $file = $this->request->getFile('file');
        if (! $file || ! $file->isValid()) {
            return redirect()->back()->with('error', 'File tidak valid.');
        }

        $ext = strtolower($file->getClientExtension());
        if (! in_array($ext, ['xlsx', 'xls', 'csv'], true)) {
            return redirect()->back()->with('error', 'Format file harus xlsx, xls, atau csv.');
        }

        $spreadsheet = IOFactory::load($file->getTempName());
        $rows        = $spreadsheet->getActiveSheet()->toArray();
        if (count($rows) < 2) {
            return redirect()->back()->with('error', 'File kosong atau hanya berisi header.');
        }

        $catMap = [];
        foreach ((new CategoryModel())->findAll() as $c) {
            $catMap[strtoupper(trim($c['code']))] = (int) $c['id'];
        }

        $itemModel    = new PriceItemModel();
        $historyModel = new PriceItemHistoryModel();
        $errors       = [];
        $imported     = 0;

        $db = Database::connect();
        $db->transStart();

        foreach (array_slice($rows, 1) as $idx => $row) {
            $lineNo = $idx + 2;
            $code   = trim((string) ($row[0] ?? ''));
            $name   = trim((string) ($row[1] ?? ''));
            $catKey = strtoupper(trim((string) ($row[2] ?? '')));
            $unit   = trim((string) ($row[3] ?? ''));
            $price  = (float) ($row[4] ?? 0);
            $source = strtolower(trim((string) ($row[5] ?? 'internal')));

            if ($code === '' && $name === '') {
                continue;
            }
            if ($code === '' || $name === '' || $unit === '' || ! isset($catMap[$catKey])) {
                $errors[] = "Baris {$lineNo}: data tidak lengkap atau category_code '{$catKey}' tidak ditemukan.";
                continue;
            }
            if (! in_array($source, ['internal', 'vendor', 'ahsp'], true)) {
                $source = 'internal';
            }

            $existing = $itemModel->where('code', $code)->first();
            if ($existing) {
                $oldPrice = (float) $existing['base_price'];
                $itemModel->update($existing['id'], [
                    'category_id' => $catMap[$catKey],
                    'name'        => $name,
                    'unit'        => $unit,
                    'base_price'  => $price,
                    'source'      => $source,
                ]);
                if ($oldPrice !== $price) {
                    $historyModel->insert([
                        'price_item_id' => $existing['id'],
                        'old_price'     => $oldPrice,
                        'new_price'     => $price,
                        'changed_at'    => date('Y-m-d H:i:s'),
                        'changed_by'    => auth()->id(),
                    ]);
                }
            } else {
                $newId = $itemModel->insert([
                    'category_id' => $catMap[$catKey],
                    'code'        => $code,
                    'name'        => $name,
                    'unit'        => $unit,
                    'base_price'  => $price,
                    'source'      => $source,
                ]);
                $historyModel->insert([
                    'price_item_id' => $newId,
                    'old_price'     => 0,
                    'new_price'     => $price,
                    'changed_at'    => date('Y-m-d H:i:s'),
                    'changed_by'    => auth()->id(),
                ]);
            }
            $imported++;
        }

        if ($errors !== []) {
            $db->transRollback();
            return redirect()->back()->with('error', implode(' | ', array_slice($errors, 0, 5)));
        }

        $db->transComplete();
        (new AuditService())->log('price_item.import', 'price_items', null, null, ['imported' => $imported]);

        return redirect()->to('/master/price-items')->with('success', "{$imported} item harga berhasil diimport.");
    }
}
