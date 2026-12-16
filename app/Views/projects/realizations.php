<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="mb-1">Realisasi &amp; Change Order — <?= esc($project['code']) ?></h4>
    <small class="text-muted"><?= esc($project['name']) ?></small>
  </div>
  <a href="<?= base_url('projects/' . $project['id']) ?>" class="btn btn-outline-secondary">Kembali ke Proyek</a>
</div>

<div class="card mb-4">
  <div class="card-header"><h5 class="mb-0">Catat Realisasi Periode</h5></div>
  <div class="card-body">
    <form action="<?= base_url('projects/' . $project['id'] . '/realizations') ?>" method="post" class="row g-3">
      <?= csrf_field() ?>
      <div class="col-md-3">
        <label class="form-label">Periode</label>
        <input type="date" name="period" class="form-control" value="<?= date('Y-m-d') ?>" required />
      </div>
      <div class="col-md-3">
        <label class="form-label">Realisasi Biaya (Rp)</label>
        <input type="number" step="0.01" min="0" name="amount_spent" class="form-control" required />
      </div>
      <div class="col-md-2">
        <label class="form-label">Progres Fisik (%)</label>
        <input type="number" step="0.01" min="0" max="100" name="physical_progress_pct" class="form-control" required />
      </div>
      <div class="col-md-3">
        <label class="form-label">Catatan</label>
        <input type="text" name="notes" class="form-control" />
      </div>
      <div class="col-md-1 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100">Simpan</button>
      </div>
    </form>
  </div>
</div>

<?php if (empty($realizations)): ?>
  <div class="card"><div class="card-body text-center text-muted py-4">Belum ada catatan realisasi.</div></div>
<?php else: ?>
  <?php foreach ($realizations as $r): ?>
    <div class="card mb-3">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <strong>Periode <?= esc($r['period']) ?></strong> —
          Terpakai: Rp <?= number_format((float) $r['amount_spent'], 0, ',', '.') ?> |
          Fisik: <?= esc($r['physical_progress_pct']) ?>%
        </div>
        <small class="text-muted"><?= esc($r['notes'] ?? '') ?></small>
      </div>
      <div class="card-body">
        <h6>Change Orders</h6>
        <?php $cos = $changeOrders[$r['id']] ?? []; ?>
        <?php if (! empty($cos)): ?>
          <table class="table table-sm mb-3">
            <thead><tr><th>Kode</th><th class="text-end">Delta Biaya</th><th>Alasan</th><th>Status</th><th width="180">Aksi</th></tr></thead>
            <tbody>
              <?php foreach ($cos as $co): ?>
                <tr>
                  <td><code><?= esc($co['code']) ?></code></td>
                  <td class="text-end">Rp <?= number_format((float) $co['delta_amount'], 0, ',', '.') ?></td>
                  <td><?= esc($co['reason'] ?? '-') ?></td>
                  <td><span class="badge bg-label-info"><?= esc($co['status']) ?></span></td>
                  <td>
                    <form action="<?= base_url('change-orders/' . $co['id'] . '/status') ?>" method="post" class="d-flex gap-1">
                      <?= csrf_field() ?>
                      <select name="status" class="form-select form-select-sm">
                        <?php foreach (['draft', 'approved', 'rejected'] as $st): ?>
                          <option value="<?= $st ?>" <?= $st === $co['status'] ? 'selected' : '' ?>><?= $st ?></option>
                        <?php endforeach; ?>
                      </select>
                      <button type="submit" class="btn btn-sm btn-outline-primary">Set</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>

        <form action="<?= base_url('realizations/' . $r['id'] . '/change-orders') ?>" method="post" class="row g-2">
          <?= csrf_field() ?>
          <div class="col-md-2"><input type="text" name="code" class="form-control form-control-sm" placeholder="CO-01" required /></div>
          <div class="col-md-3"><input type="number" step="0.01" name="delta_amount" class="form-control form-control-sm" placeholder="Delta Rp (+/-)" required /></div>
          <div class="col-md-5"><input type="text" name="reason" class="form-control form-control-sm" placeholder="Alasan change order" /></div>
          <div class="col-md-2"><button type="submit" class="btn btn-sm btn-outline-primary w-100">+ Change Order</button></div>
        </form>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>
<?= $this->endSection() ?>
