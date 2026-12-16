<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="mb-1"><?= esc($project['code'] . ' — ' . $project['name']) ?></h4>
    <small class="text-muted"><?= esc($project['hospital_name'] . ' / ' . $project['unit_name'] . ' | TA ' . $project['fiscal_year'] . ' | ' . $project['type']) ?></small>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('projects/' . $project['id'] . '/realizations') ?>" class="btn btn-outline-info">Realisasi &amp; Change Order</a>
    <form action="<?= base_url('projects/' . $project['id'] . '/rab') ?>" method="post">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-primary">
        <i class="bx bx-plus me-1"></i> Buat RAB Baru
      </button>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h5 class="mb-0">Daftar Versi RAB</h5>
  </div>
  <div class="table-responsive text-nowrap">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>Versi</th>
          <th>Status</th>
          <th class="text-end">Subtotal</th>
          <th class="text-end">Grand Total</th>
          <th>Diajukan</th>
          <th width="120">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rabs)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">Belum ada versi RAB. Klik "Buat RAB Baru".</td></tr>
        <?php else: ?>
          <?php foreach ($rabs as $r): ?>
            <tr>
              <td><strong>v<?= esc($r['version']) ?></strong></td>
              <td><span class="badge bg-label-primary"><?= esc($r['status']) ?></span></td>
              <td class="text-end">Rp <?= number_format((float) $r['subtotal'], 0, ',', '.') ?></td>
              <td class="text-end fw-semibold">Rp <?= number_format((float) $r['grand_total'], 0, ',', '.') ?></td>
              <td><?= esc($r['submitted_at'] ?? '-') ?></td>
              <td>
                <a href="<?= base_url('rab/' . $r['id']) ?>" class="btn btn-sm btn-outline-primary">Buka</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= view('partials/attachments', [
  'ownerType'   => 'project',
  'ownerId'     => $project['id'],
  'attachments' => $attachments ?? [],
  'canUpload'   => true,
]) ?>
<?= $this->endSection() ?>
