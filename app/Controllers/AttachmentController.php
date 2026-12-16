<?php

namespace App\Controllers;

use App\Models\AttachmentModel;
use App\Services\AuditService;

class AttachmentController extends BaseController
{
    public function upload()
    {
        $ownerType = (string) $this->request->getPost('owner_type');
        $ownerId   = (int) $this->request->getPost('owner_id');

        if (! in_array($ownerType, ['project', 'rab_header'], true) || $ownerId <= 0) {
            return redirect()->back()->with('error', 'Target lampiran tidak valid.');
        }

        if (! $this->validate([
            'file' => 'uploaded[file]|max_size[file,10240]|ext_in[file,pdf,jpg,jpeg,png,xlsx,xls,doc,docx]',
        ])) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $file    = $this->request->getFile('file');
        $subDir  = 'attachments/' . $ownerType . '/' . $ownerId;
        $destDir = WRITEPATH . 'uploads/' . $subDir;
        if (! is_dir($destDir)) {
            mkdir($destDir, 0775, true);
        }

        $newName = $file->getRandomName();
        $mime    = $file->getClientMimeType();
        $file->move($destDir, $newName);

        $id = (new AttachmentModel())->insert([
            'owner_type'  => $ownerType,
            'owner_id'    => $ownerId,
            'path'        => $subDir . '/' . $newName,
            'mime'        => $mime,
            'uploaded_by' => auth()->id(),
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        (new AuditService())->log('attachment.upload', 'attachments', (int) $id, null, ['owner' => "{$ownerType}:{$ownerId}"]);

        return redirect()->back()->with('success', 'Lampiran diunggah.');
    }

    public function download(int $id)
    {
        $att = (new AttachmentModel())->find($id);
        if (! $att) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $fullPath = WRITEPATH . 'uploads/' . $att['path'];
        if (! is_file($fullPath)) {
            return redirect()->back()->with('error', 'File lampiran tidak ditemukan di server.');
        }

        return $this->response->download($fullPath, null)->setFileName(basename($att['path']));
    }

    public function delete(int $id)
    {
        $model = new AttachmentModel();
        $att   = $model->find($id);
        if (! $att) {
            return redirect()->back()->with('error', 'Lampiran tidak ditemukan.');
        }

        $fullPath = WRITEPATH . 'uploads/' . $att['path'];
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }

        $model->delete($id);
        (new AuditService())->log('attachment.delete', 'attachments', $id);

        return redirect()->back()->with('success', 'Lampiran dihapus.');
    }
}
