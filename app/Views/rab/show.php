<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $editable = empty($readOnly) && in_array($rab['status'], ['DRAFT', 'REJECTED'], true); ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div>
    <h4 class="mb-1">RAB v<?= esc($rab['version']) ?> — <?= esc($rab['project_code']) ?></h4>
    <small class="text-muted"><?= esc($rab['project_name'] . ' | ' . $rab['unit_name']) ?> | Status: <span class="badge bg-label-primary"><?= esc($rab['status']) ?></span></small>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="<?= base_url('rab/' . $rab['id'] . '/export/excel') ?>" class="btn btn-outline-success">Export Excel</a>
    <a href="<?= base_url('rab/' . $rab['id'] . '/export/pdf') ?>" target="_blank" class="btn btn-outline-danger">Export PDF</a>
    <?php if ($editable && ! empty($items)): ?>
      <form action="<?= base_url('rab/' . $rab['id'] . '/submit') ?>" method="post" onsubmit="return confirm('Ajukan RAB untuk approval?')">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-primary">Ajukan Approval</button>
      </form>
    <?php elseif (empty($readOnly) && $rab['status'] === 'LOCKED'): ?>
      <form action="<?= base_url('rab/' . $rab['id'] . '/revise') ?>" method="post" onsubmit="return confirm('Buat versi revisi baru (DRAFT)?')">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-warning">Buat Revisi</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<?php if ($editable): ?>
<div class="card mb-4">
  <div class="card-header"><h5 class="mb-0">Tambah Item RAB</h5></div>
  <div class="card-body">
    <form action="<?= base_url('rab/' . $rab['id'] . '/items') ?>" method="post" class="row g-3">
      <?= csrf_field() ?>
      <div class="col-md-4">
        <label class="form-label">Master Harga / AHSP (Opsional)</label>
        <select name="price_item_id" id="masterPriceSelect" class="form-select" onchange="fillFromMaster(this)">
          <option value="">-- Input Manual --</option>
          <?php if (! empty($priceItems)): ?>
            <optgroup label="Master Item Harga">
              <?php foreach ($priceItems as $pi): ?>
                <option value="<?= esc($pi['id']) ?>" data-kind="price"
                  data-cat="<?= esc($pi['category_id']) ?>"
                  data-name="<?= esc($pi['name']) ?>"
                  data-unit="<?= esc($pi['unit']) ?>"
                  data-price="<?= esc($pi['base_price']) ?>">
                  <?= esc($pi['code'] . ' - ' . $pi['name'] . ' (Rp ' . number_format((float) $pi['base_price'], 0, ',', '.') . ')') ?>
                </option>
              <?php endforeach; ?>
            </optgroup>
          <?php endif; ?>
          <?php if (! empty($ahspTemplates)): ?>
            <optgroup label="Template AHSP">
              <?php foreach ($ahspTemplates as $ah): ?>
                <option value="" data-kind="ahsp" data-ahsp-id="<?= esc($ah['id']) ?>"
                  data-cat="<?= esc($ah['category_id']) ?>"
                  data-name="<?= esc($ah['name']) ?>"
                  data-unit="<?= esc($ah['unit']) ?>"
                  data-price="<?= esc($ah['total_unit_cost']) ?>">
                  <?= esc($ah['code'] . ' - ' . $ah['name'] . ' (Rp ' . number_format((float) $ah['total_unit_cost'], 0, ',', '.') . ')') ?>
                </option>
              <?php endforeach; ?>
            </optgroup>
          <?php endif; ?>
        </select>
        <input type="hidden" name="ahsp_template_id" id="itemAhspId" value="" />
      </div>
      <div class="col-md-3">
        <label class="form-label">Kategori</label>
        <select name="category_id" id="itemCategory" class="form-select" required>
          <?php foreach ($categories as $c): ?>
            <option value="<?= esc($c['id']) ?>"><?= esc($c['code'] . ' - ' . $c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-5">
        <label class="form-label">Uraian Pekerjaan</label>
        <input type="text" name="description" id="itemDesc" class="form-control" required />
      </div>
      <div class="col-md-2">
        <label class="form-label">Volume</label>
        <input type="number" step="0.0001" min="0.0001" name="volume" class="form-control" value="1" required />
      </div>
      <div class="col-md-2">
        <label class="form-label">Satuan</label>
        <input type="text" name="unit" id="itemUnit" class="form-control" required />
      </div>
      <div class="col-md-3">
        <label class="form-label">Harga Satuan (Snapshot)</label>
        <input type="number" step="0.01" min="0" name="unit_price" id="itemPrice" class="form-control" required />
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100">Tambah</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<div class="row">
  <div class="col-lg-8 mb-4">
    <div class="card">
      <div class="card-header"><h5 class="mb-0">Rincian Item</h5></div>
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
              <?php if ($editable): ?><th></th><?php endif; ?>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($items)): ?>
              <tr><td colspan="<?= $editable ? 7 : 6 ?>" class="text-center text-muted py-4">Belum ada item RAB.</td></tr>
            <?php else: ?>
              <?php foreach ($items as $it): ?>
                <tr>
                  <td><small><?= esc($it['category_name']) ?></small></td>
                  <td><?= esc($it['description']) ?></td>
                  <td class="text-end"><?= rtrim(rtrim(number_format((float) $it['volume'], 4, ',', '.'), '0'), ',') ?></td>
                  <td><?= esc($it['unit']) ?></td>
                  <td class="text-end">Rp <?= number_format((float) $it['unit_price'], 0, ',', '.') ?></td>
                  <td class="text-end">Rp <?= number_format((float) $it['subtotal'], 0, ',', '.') ?></td>
                  <?php if ($editable): ?>
                    <td>
                      <form action="<?= base_url('rab/items/' . $it['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus item?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-outline-danger">×</button>
                      </form>
                    </td>
                  <?php endif; ?>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-4 mb-4">
    <div class="card mb-4">
      <div class="card-header"><h5 class="mb-0">Ringkasan Biaya</h5></div>
      <div class="card-body">
        <dl class="row mb-3">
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

        <?php if ($editable): ?>
          <form action="<?= base_url('rab/' . $rab['id'] . '/settings') ?>" method="post" class="row g-2">
            <?= csrf_field() ?>
            <div class="col-4">
              <label class="form-label small">Overhead %</label>
              <input type="number" step="0.01" name="overhead_pct" class="form-control form-control-sm" value="<?= esc($rab['overhead_pct']) ?>" />
            </div>
            <div class="col-4">
              <label class="form-label small">Contingency %</label>
              <input type="number" step="0.01" name="contingency_pct" class="form-control form-control-sm" value="<?= esc($rab['contingency_pct']) ?>" />
            </div>
            <div class="col-4">
              <label class="form-label small">PPN %</label>
              <input type="number" step="0.01" name="tax_pct" class="form-control form-control-sm" value="<?= esc($rab['tax_pct']) ?>" />
            </div>
            <div class="col-12">
              <textarea name="notes" rows="2" class="form-control form-control-sm" placeholder="Catatan"><?= esc($rab['notes'] ?? '') ?></textarea>
            </div>
            <div class="col-12">
              <button type="submit" class="btn btn-sm btn-outline-primary w-100">Hitung Ulang</button>
            </div>
          </form>
        <?php endif; ?>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h5 class="mb-0">Riwayat Approval</h5></div>
      <ul class="list-group list-group-flush">
        <?php if (empty($approvals)): ?>
          <li class="list-group-item text-muted">Belum diajukan.</li>
        <?php else: ?>
          <?php foreach ($approvals as $ap): ?>
            <li class="list-group-item">
              <div class="d-flex justify-content-between">
                <strong>Level <?= esc($ap['level']) ?></strong>
                <span class="badge bg-label-<?= $ap['status'] === 'APPROVED' ? 'success' : ($ap['status'] === 'REJECTED' ? 'danger' : 'warning') ?>"><?= esc($ap['status']) ?></span>
              </div>
              <small class="text-muted"><?= esc(($ap['approver_name'] ?? '-') . ' | ' . ($ap['acted_at'] ?? 'Menunggu')) ?></small>
              <?php if (! empty($ap['note'])): ?>
                <div class="small mt-1"><?= esc($ap['note']) ?></div>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        <?php endif; ?>
      </ul>
    </div>

    <?= view('partials/attachments', [
      'ownerType'   => 'rab_header',
      'ownerId'     => $rab['id'],
      'attachments' => $attachments ?? [],
      'canUpload'   => $editable,
    ]) ?>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function fillFromMaster(sel) {
  const opt = sel.options[sel.selectedIndex];
  const ahspInput = document.getElementById('itemAhspId');
  if (!opt.dataset.cat) {
    if (ahspInput) ahspInput.value = '';
    return;
  }
  if (ahspInput) ahspInput.value = opt.dataset.kind === 'ahsp' ? (opt.dataset.ahspId || '') : '';
  document.getElementById('itemCategory').value = opt.dataset.cat;
  document.getElementById('itemDesc').value = opt.dataset.name;
  document.getElementById('itemUnit').value = opt.dataset.unit;
  document.getElementById('itemPrice').value = opt.dataset.price;
}
</script>
<?= $this->endSection() ?>
