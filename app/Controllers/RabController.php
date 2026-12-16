<?php

namespace App\Controllers;

use App\Models\AhspTemplateModel;
use App\Models\ApprovalModel;
use App\Models\AttachmentModel;
use App\Models\CategoryModel;
use App\Models\PriceItemModel;
use App\Models\RabHeaderModel;
use App\Models\RabItemModel;
use App\Services\ApprovalService;
use App\Services\AuditService;
use App\Services\RabCalculator;
use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class RabController extends BaseController
{
    public function show(int $id): string
    {
        $header = (new RabHeaderModel())->findWithProject($id);
        if (! $header) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('rab/show', [
            'title'         => "RAB v{$header['version']} - {$header['project_code']}",
            'rab'           => $header,
            'items'         => (new RabItemModel())->listForHeader($id),
            'approvals'     => (new ApprovalModel())->listForHeader($id),
            'categories'    => (new CategoryModel())->orderBy('code', 'ASC')->findAll(),
            'priceItems'    => (new PriceItemModel())->orderBy('name', 'ASC')->findAll(),
            'ahspTemplates' => (new AhspTemplateModel())->orderBy('name', 'ASC')->findAll(),
            'attachments'   => (new AttachmentModel())->listForOwner('rab_header', $id),
        ]);
    }

    public function updateSettings(int $id)
    {
        $header = (new RabHeaderModel())->find($id);
        if (! $header || ! in_array($header['status'], ['DRAFT', 'REJECTED'], true)) {
            return redirect()->back()->with('error', 'RAB tidak dalam status DRAFT.');
        }

        (new RabHeaderModel())->update($id, [
            'overhead_pct'    => (float) $this->request->getPost('overhead_pct'),
            'contingency_pct' => (float) $this->request->getPost('contingency_pct'),
            'tax_pct'         => (float) $this->request->getPost('tax_pct'),
            'notes'           => trim((string) $this->request->getPost('notes')) ?: null,
        ]);

        (new RabCalculator())->recalculate($id);

        return redirect()->to('/rab/' . $id)->with('success', 'Parameter RAB diperbarui.');
    }

    public function addItem(int $id)
    {
        $header = (new RabHeaderModel())->find($id);
        if (! $header || ! in_array($header['status'], ['DRAFT', 'REJECTED'], true)) {
            return redirect()->back()->with('error', 'RAB terkunci dan tidak bisa diubah.');
        }

        if (! $this->validate([
            'category_id' => 'required|is_natural_no_zero',
            'description' => 'required|max_length[255]',
            'volume'      => 'required|decimal|greater_than[0]',
            'unit'        => 'required|max_length[30]',
            'unit_price'  => 'required|decimal|greater_than_equal_to[0]',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $volume    = (float) $this->request->getPost('volume');
        $unitPrice = (float) $this->request->getPost('unit_price');
        $subtotal  = round($volume * $unitPrice, 2);

        (new RabItemModel())->insert([
            'rab_header_id'    => $id,
            'category_id'      => (int) $this->request->getPost('category_id'),
            'price_item_id'    => $this->request->getPost('price_item_id') ?: null,
            'ahsp_template_id' => $this->request->getPost('ahsp_template_id') ?: null,
            'description'      => trim((string) $this->request->getPost('description')),
            'volume'        => $volume,
            'unit'          => trim((string) $this->request->getPost('unit')),
            'unit_price'    => $unitPrice,
            'subtotal'      => $subtotal,
            'sort_order'    => 0,
        ]);

        (new RabCalculator())->recalculate($id);

        return redirect()->to('/rab/' . $id)->with('success', 'Item RAB ditambahkan.');
    }

    public function deleteItem(int $itemId)
    {
        $itemModel = new RabItemModel();
        $item      = $itemModel->find($itemId);
        if (! $item) {
            return redirect()->back()->with('error', 'Item tidak ditemukan.');
        }

        $header = (new RabHeaderModel())->find($item['rab_header_id']);
        if (! $header || ! in_array($header['status'], ['DRAFT', 'REJECTED'], true)) {
            return redirect()->back()->with('error', 'RAB terkunci dan tidak bisa diubah.');
        }

        $itemModel->delete($itemId);
        (new RabCalculator())->recalculate((int) $item['rab_header_id']);

        return redirect()->to('/rab/' . $item['rab_header_id'])->with('success', 'Item dihapus.');
    }

    public function submit(int $id)
    {
        try {
            (new ApprovalService())->submit($id, (int) auth()->id());
            return redirect()->to('/rab/' . $id)->with('success', 'RAB berhasil diajukan untuk approval.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function revise(int $id)
    {
        try {
            $newId = (new ApprovalService())->revise($id, (int) auth()->id());
            return redirect()->to('/rab/' . $newId)->with('success', 'Revisi RAB baru dibuat.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function export(int $id, string $format)
    {
        $header = (new RabHeaderModel())->findWithProject($id);
        if (! $header) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $items = (new RabItemModel())->listForHeader($id);

        (new AuditService())->log('rab.export_' . $format, 'rab_headers', $id);

        if ($format === 'excel') {
            $spreadsheet = new Spreadsheet();
            $sheet       = $spreadsheet->getActiveSheet();
            $sheet->fromArray([
                ['Proyek', $header['project_code'] . ' - ' . $header['project_name']],
                ['Unit', $header['unit_name']],
                ['Versi / Status', 'v' . $header['version'] . ' (' . $header['status'] . ')'],
                [],
                ['No', 'Kategori', 'Uraian Pekerjaan', 'Volume', 'Satuan', 'Harga Satuan', 'Subtotal'],
            ]);

            $rowNum = 6;
            foreach ($items as $idx => $it) {
                $sheet->fromArray([
                    $idx + 1,
                    $it['category_name'],
                    $it['description'],
                    (float) $it['volume'],
                    $it['unit'],
                    (float) $it['unit_price'],
                    (float) $it['subtotal'],
                ], null, "A{$rowNum}");
                $rowNum++;
            }

            $sheet->fromArray([
                ['', '', '', '', '', 'Subtotal', (float) $header['subtotal']],
                ['', '', '', '', '', 'Overhead (' . $header['overhead_pct'] . '%)', (float) $header['overhead_amt']],
                ['', '', '', '', '', 'Contingency (' . $header['contingency_pct'] . '%)', (float) $header['contingency_amt']],
                ['', '', '', '', '', 'PPN (' . $header['tax_pct'] . '%)', (float) $header['tax_amt']],
                ['', '', '', '', '', 'Grand Total', (float) $header['grand_total']],
            ], null, 'A' . ($rowNum + 1));

            $writer = new Xlsx($spreadsheet);
            ob_start();
            $writer->save('php://output');
            $bytes = ob_get_clean();

            return $this->response
                ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
                ->setHeader('Content-Disposition', 'attachment; filename="RAB-' . $header['project_code'] . '-v' . $header['version'] . '.xlsx"')
                ->setBody($bytes);
        }

        if ($format === 'pdf') {
            $html   = view('rab/pdf', ['rab' => $header, 'items' => $items]);
            $dompdf = new Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            return $this->response
                ->setHeader('Content-Type', 'application/pdf')
                ->setHeader('Content-Disposition', 'inline; filename="RAB-' . $header['project_code'] . '-v' . $header['version'] . '.pdf"')
                ->setBody($dompdf->output());
        }

        return redirect()->back()->with('error', 'Format export tidak dikenal.');
    }
}
