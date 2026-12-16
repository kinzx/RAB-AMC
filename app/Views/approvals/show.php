<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="mb-1">Review RAB v<?= esc($rab['version']) ?> — <?= esc($rab['project_code']) ?></h4>
    <small class="text-muted"><?= esc($rab['project_name'] . ' | ' . $rab['unit_name']) ?> | Status: <span class="badge bg-label-info"><?= esc($rab['status']) ?></span></small>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('rab/' . $rab['id'] . '/export/excel') ?>" class="btn btn-outline-success">Excel</a>
    <a href="<?= base_url('rab/' . $rab['id'] . '/export/pdf') ?>" target="_blank" class="btn btn-outline-danger">PDF</a>
  </div>
</div>

<div class="row">
  <div class="col-lg-8 mb-4">
    <div class="card">
      <div class="card-header"><h5 class="mb-0">Rincian Item RAB</h5></div>
      <div class="table-responsive text-nowrap">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>Kategori</th>
              <th>Uraian</th>
              <th class="text-end">Vol</th>
              <th>Sat</th>
              <th class="text-end">Harga Satuan</th>
              <th class="text-end">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $it): ?>
              <tr>
                <td><small><?= esc($it['category_name']) ?></small></td>
                <td><?= esc($it['description']) ?></td>
                <td class="text-end"><?= rtrim(rtrim(number_format((float) $it['volume'], 4, ',', '.'), '0'), ',') ?></td>
                <td><?= esc($it['unit']) ?></td>
                <td class="text-end">Rp <?= number_format((float) $it['unit_price'], 0, ',', '.') ?></td>
                <td class="text-end">Rp <?= number_format((float) $it['subtotal'], 0, ',', '.') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-4 mb-4">
    <div class="card mb-4">
      <div class="card-header"><h5 class="mb-0">Ringkasan</h5></div>
      <div class="card-body">
        <dl class="row mb-0">
          <dt class="col-6">Subtotal</dt>
          <dd class="col-6 text-end">Rp <?= number_format((float) $rab['subtotal'], 0, ',', '.') ?></dd>
          <dt class="col-6">Overhead (<?= esc($rab['overhead_pct']) ?>%)</dt>
          <dd class="col-6 text-end">Rp <?= number_format((float) $rab['overhead_amt'], 0, ',', '.') ?></dd>
          <dt class="col-6">Contingency (<?= esc($rab['contingency_pct']) ?>%)</dt>
          <dd class="col-6 text-end">Rp <?= number_format((float) $rab['contingency_amt'], 0, ',', '.') ?></dd>
          <dt class="col-6">PPN (<?= esc($rab['tax_pct']) ?>%)</dt>
          <dd class="col-6 text-end">Rp <?= number_format((float) $rab['tax_amt'], 0, ',', '.') ?></dd>
          <dt class="col-6 border-top pt-2">Grand Total</dt>
          <dd class="col-6 text-end border-top pt-2 fw-bold text-primary">Rp <?= number_format((float) $rab['grand_total'], 0, ',', '.') ?></dd>
        </dl>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header"><h5 class="mb-0">Keputusan Approval</h5></div>
      <div class="card-body">
        <form action="<?= base_url('approvals/' . $rab['id'] . '/approve') ?>" method="post" class="mb-3">
          <?= csrf_field() ?>
          <textarea name="note" rows="2" class="form-control mb-2" placeholder="Catatan approval (opsional)"></textarea>
          <button type="submit" class="btn btn-success w-100" onclick="return confirm('Setujui RAB ini?')">Approve</button>
        </form>
        <form action="<?= base_url('approvals/' . $rab['id'] . '/reject') ?>" method="post">
          <?= csrf_field() ?>
          <textarea name="note" rows="2" class="form-control mb-2" placeholder="Alasan penolakan (wajib)" required></textarea>
          <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Tolak dan kembalikan ke DRAFT?')">Reject / Minta Revisi</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
