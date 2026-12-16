<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="mb-1"><?= esc($template['code'] . ' — ' . $template['name']) ?></h4>
    <small class="text-muted">Kategori: <?= esc($template['category_name']) ?> | Satuan: <?= esc($template['unit']) ?> | Total Harga Satuan: <strong>Rp <?= number_format((float) $template['total_unit_cost'], 0, ',', '.') ?></strong></small>
  </div>
  <a href="<?= base_url('master/ahsp') ?>" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card mb-4">
  <div class="card-header"><h5 class="mb-0">Tambah Komponen (Bahan / Upah / Alat)</h5></div>
  <div class="card-body">
    <form action="<?= base_url('master/ahsp/' . $template['id'] . '/components') ?>" method="post" class="row g-3">
      <?= csrf_field() ?>
      <div class="col-md-5">
        <label class="form-label">Uraian Komponen</label>
        <input type="text" name="description" class="form-control" placeholder="Semen / Pekerja / Mandor" required />
      </div>
      <div class="col-md-2">
        <label class="form-label">Koefisien</label>
        <input type="number" step="0.0001" min="0.0001" name="coefficient" class="form-control" required />
      </div>
      <div class="col-md-3">
        <label class="form-label">Harga Satuan</label>
        <input type="number" step="0.01" min="0" name="unit_price" class="form-control" required />
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100">Tambah</button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="table-responsive text-nowrap">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>Komponen</th>
          <th class="text-end">Koefisien</th>
          <th class="text-end">Harga Satuan</th>
          <th class="text-end">Jumlah</th>
          <th width="90"></th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($components)): ?>
          <tr><td colspan="5" class="text-center text-muted py-4">Belum ada komponen.</td></tr>
        <?php else: ?>
          <?php foreach ($components as $c): ?>
            <tr>
              <td><?= esc($c['description']) ?></td>
              <td class="text-end"><?= rtrim(rtrim(number_format((float) $c['coefficient'], 4, ',', '.'), '0'), ',') ?></td>
              <td class="text-end">Rp <?= number_format((float) $c['unit_price'], 0, ',', '.') ?></td>
              <td class="text-end">Rp <?= number_format((float) $c['coefficient'] * (float) $c['unit_price'], 0, ',', '.') ?></td>
              <td>
                <form action="<?= base_url('master/ahsp/components/' . $c['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus komponen?')">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
