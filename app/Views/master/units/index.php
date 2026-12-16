<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Master Unit RS</h4>
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#unitModal" onclick="openUnitModal()">
    <i class="bx bx-plus me-1"></i> Tambah Unit
  </button>
</div>

<div class="card">
  <div class="table-responsive text-nowrap">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Nama Unit</th>
          <th>Tipe</th>
          <th>Rumah Sakit</th>
          <th>Parent</th>
          <th width="140">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($units)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data unit.</td></tr>
        <?php else: ?>
          <?php foreach ($units as $u): ?>
            <tr>
              <td><code><?= esc($u['code']) ?></code></td>
              <td><?= esc($u['name']) ?></td>
              <td><span class="badge bg-label-info"><?= esc($u['type']) ?></span></td>
              <td><?= esc($u['hospital_name']) ?></td>
              <td><?= esc($u['parent_name'] ?? '-') ?></td>
              <td>
                <button type="button" class="btn btn-sm btn-outline-primary"
                  data-bs-toggle="modal" data-bs-target="#unitModal"
                  onclick='openUnitModal(<?= json_encode($u, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                  Edit
                </button>
                <form action="<?= base_url('master/units/' . $u['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus unit ini?')">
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

<div class="modal fade" id="unitModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="unitForm" action="<?= base_url('master/units') ?>" method="post" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title" id="unitModalTitle">Tambah Unit</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Rumah Sakit</label>
          <select name="hospital_id" id="unitHospitalId" class="form-select" required>
            <?php foreach ($hospitals as $h): ?>
              <option value="<?= esc($h['id']) ?>"><?= esc($h['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Parent Unit (Opsional)</label>
          <select name="parent_id" id="unitParentId" class="form-select">
            <option value="">-- Tidak Ada --</option>
            <?php foreach ($units as $u): ?>
              <option value="<?= esc($u['id']) ?>"><?= esc($u['code'] . ' - ' . $u['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="row">
          <div class="col-md-5 mb-3">
            <label class="form-label">Kode</label>
            <input type="text" name="code" id="unitCode" class="form-control" required />
          </div>
          <div class="col-md-7 mb-3">
            <label class="form-label">Tipe</label>
            <select name="type" id="unitType" class="form-select" required>
              <option value="gedung">gedung</option>
              <option value="lantai">lantai</option>
              <option value="ruang">ruang</option>
            </select>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Nama Unit</label>
          <input type="text" name="name" id="unitName" class="form-control" required />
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

<?= $this->section('scripts') ?>
<script>
function openUnitModal(data = null) {
  const form = document.getElementById('unitForm');
  const title = document.getElementById('unitModalTitle');
  if (data) {
    form.action = '<?= base_url('master/units') ?>/' + data.id + '/update';
    title.textContent = 'Edit Unit';
    document.getElementById('unitHospitalId').value = data.hospital_id;
    document.getElementById('unitParentId').value = data.parent_id || '';
    document.getElementById('unitCode').value = data.code;
    document.getElementById('unitType').value = data.type;
    document.getElementById('unitName').value = data.name;
  } else {
    form.action = '<?= base_url('master/units') ?>';
    title.textContent = 'Tambah Unit';
    form.reset();
  }
}
</script>
<?= $this->endSection() ?>
