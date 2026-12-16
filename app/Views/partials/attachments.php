<div class="card mt-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Lampiran Dokumen</h5>
  </div>
  <div class="card-body">
    <?php if (! empty($canUpload)): ?>
      <form action="<?= base_url('attachments/upload') ?>" method="post" enctype="multipart/form-data" class="row g-2 mb-3">
        <?= csrf_field() ?>
        <input type="hidden" name="owner_type" value="<?= esc($ownerType) ?>" />
        <input type="hidden" name="owner_id" value="<?= esc($ownerId) ?>" />
        <div class="col-md-9">
          <input type="file" name="file" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png,.xlsx,.xls,.doc,.docx" required />
        </div>
        <div class="col-md-3">
          <button type="submit" class="btn btn-sm btn-outline-primary w-100">Upload</button>
        </div>
      </form>
    <?php endif; ?>

    <?php if (empty($attachments)): ?>
      <p class="text-muted small mb-0">Belum ada lampiran.</p>
    <?php else: ?>
      <ul class="list-group list-group-flush">
        <?php foreach ($attachments as $att): ?>
          <li class="list-group-item d-flex justify-content-between align-items-center px-0">
            <div>
              <a href="<?= base_url('attachments/' . $att['id'] . '/download') ?>"><?= esc(basename($att['path'])) ?></a>
              <small class="text-muted d-block"><?= esc(($att['uploader_name'] ?? '-') . ' | ' . $att['created_at']) ?></small>
            </div>
            <?php if (! empty($canUpload)): ?>
              <form action="<?= base_url('attachments/' . $att['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus lampiran?')">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-danger">×</button>
              </form>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</div>
