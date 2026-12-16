<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Proyek RAB</h4>
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#projectModal">
    <i class="bx bx-plus me-1"></i> Proyek Baru
  </button>
</div>

<div class="card">
  <div class="table-responsive text-nowrap">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Nama Proyek</th>
          <th>Unit</th>
          <th>Tahun</th>
          <th>Jenis</th>
          <th>Status</th>
          <th width="100">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($projects)): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">Belum ada proyek.</td></tr>
        <?php else: ?>
          <?php foreach ($projects as $p): ?>
            <tr>
              <td><code><?= esc($p['code']) ?></code></td>
              <td><?= esc($p['name']) ?></td>
              <td><?= esc($p['unit_name']) ?></td>
              <td><?= esc($p['fiscal_year']) ?></td>
              <td><span class="badge bg-label-info"><?= esc($p['type']) ?></span></td>
              <td><span class="badge bg-label-secondary"><?= esc($p['status']) ?></span></td>
              <td>
                <a href="<?= base_url('projects/' . $p['id']) ?>" class="btn btn-sm btn-outline-primary">Buka</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="projectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="<?= base_url('projects') ?>" method="post" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title">Proyek RAB Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-5 mb-3">
            <label class="form-label">Kode Proyek</label>
            <input type="text" name="code" class="form-control" placeholder="PRJ-2026-01" required />
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label">Tahun Anggaran</label>
            <input type="number" name="fiscal_year" class="form-control" value="<?= date('Y') ?>" required />
          </div>
          <div class="col-md-3 mb-3">
            <label class="form-label">Jenis</label>
            <select name="type" class="form-select" required>
              <option value="konstruksi">konstruksi</option>
              <option value="alkes">alkes</option>
              <option value="operasional">operasional</option>
              <option value="mix">mix</option>
            </select>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Nama Proyek</label>
          <input type="text" name="name" class="form-control" required />
        </div>
        <div class="mb-3">
          <label class="form-label">Unit RS</label>
          <select name="unit_id" class="form-select" required>
            <?php foreach ($units as $u): ?>
              <option value="<?= esc($u['id']) ?>"><?= esc($u['hospital_name'] . ' - ' . $u['name']) ?></option>
            <?php endforeach; ?>
          </select>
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
