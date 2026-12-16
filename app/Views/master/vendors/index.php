<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Master Vendor</h4>
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#vendorModal" onclick="openVendorModal()">
    <i class="bx bx-plus me-1"></i> Tambah Vendor
  </button>
</div>

<div class="card">
  <div class="table-responsive text-nowrap">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>Nama Vendor</th>
          <th>Tipe</th>
          <th>Kontak</th>
          <th width="140">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($vendors)): ?>
          <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data vendor.</td></tr>
        <?php else: ?>
          <?php foreach ($vendors as $v): ?>
            <tr>
              <td><?= esc($v['name']) ?></td>
              <td><span class="badge bg-label-secondary"><?= esc($v['type']) ?></span></td>
              <td><?= esc($v['contact'] ?? '-') ?></td>
              <td>
                <button type="button" class="btn btn-sm btn-outline-primary"
                  data-bs-toggle="modal" data-bs-target="#vendorModal"
                  onclick='openVendorModal(<?= json_encode($v, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                  Edit
                </button>
                <form action="<?= base_url('master/vendors/' . $v['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus vendor ini?')">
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

<div class="modal fade" id="vendorModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="vendorForm" action="<?= base_url('master/vendors') ?>" method="post" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title" id="vendorModalTitle">Tambah Vendor</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Nama Vendor</label>
          <input type="text" name="name" id="vendorName" class="form-control" required />
        </div>
        <div class="mb-3">
          <label class="form-label">Tipe</label>
          <select name="type" id="vendorType" class="form-select" required>
            <option value="kontraktor">kontraktor</option>
            <option value="supplier">supplier</option>
            <option value="konsultan">konsultan</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Kontak</label>
          <input type="text" name="contact" id="vendorContact" class="form-control" />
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
function openVendorModal(data = null) {
  const form = document.getElementById('vendorForm');
  const title = document.getElementById('vendorModalTitle');
  if (data) {
    form.action = '<?= base_url('master/vendors') ?>/' + data.id + '/update';
    title.textContent = 'Edit Vendor';
    document.getElementById('vendorName').value = data.name;
    document.getElementById('vendorType').value = data.type;
    document.getElementById('vendorContact').value = data.contact || '';
  } else {
    form.action = '<?= base_url('master/vendors') ?>';
    title.textContent = 'Tambah Vendor';
    form.reset();
  }
}
</script>
<?= $this->endSection() ?>
