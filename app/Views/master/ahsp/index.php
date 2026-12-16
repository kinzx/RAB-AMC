<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Master Template AHSP</h4>
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ahspModal">
    <i class="bx bx-plus me-1"></i> Tambah Template
  </button>
</div>

<div class="card">
  <div class="table-responsive text-nowrap">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Nama Analisa</th>
          <th>Kategori</th>
          <th>Satuan</th>
          <th class="text-end">Harga Satuan</th>
          <th width="160">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($templates)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">Belum ada template AHSP.</td></tr>
        <?php else: ?>
          <?php foreach ($templates as $t): ?>
            <tr>
              <td><code><?= esc($t['code']) ?></code></td>
              <td><?= esc($t['name']) ?></td>
              <td><?= esc($t['category_name']) ?></td>
              <td><?= esc($t['unit']) ?></td>
              <td class="text-end fw-semibold">Rp <?= number_format((float) $t['total_unit_cost'], 0, ',', '.') ?></td>
              <td>
                <a href="<?= base_url('master/ahsp/' . $t['id']) ?>" class="btn btn-sm btn-outline-primary">Komponen</a>
                <form action="<?= base_url('master/ahsp/' . $t['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus template AHSP ini?')">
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

<div class="modal fade" id="ahspModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="<?= base_url('master/ahsp') ?>" method="post" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title">Tambah Template AHSP</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-5 mb-3">
            <label class="form-label">Kode</label>
            <input type="text" name="code" class="form-control" placeholder="AHSP-01" required />
          </div>
          <div class="col-md-7 mb-3">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-select" required>
              <?php foreach ($categories as $c): ?>
                <option value="<?= esc($c['id']) ?>"><?= esc($c['code'] . ' - ' . $c['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Nama Pekerjaan / Analisa</label>
          <input type="text" name="name" class="form-control" required />
        </div>
        <div class="mb-3">
          <label class="form-label">Satuan</label>
          <input type="text" name="unit" class="form-control" placeholder="m2 / m3 / titik" required />
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
