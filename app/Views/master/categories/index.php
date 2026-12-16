<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Master Kategori</h4>
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal" onclick="openCategoryModal()">
    <i class="bx bx-plus me-1"></i> Tambah Kategori
  </button>
</div>

<div class="card">
  <div class="table-responsive text-nowrap">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Nama Kategori</th>
          <th>Grup</th>
          <th>Parent</th>
          <th width="140">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($categories)): ?>
          <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data kategori.</td></tr>
        <?php else: ?>
          <?php foreach ($categories as $c): ?>
            <tr>
              <td><code><?= esc($c['code']) ?></code></td>
              <td><?= esc($c['name']) ?></td>
              <td><span class="badge bg-label-primary"><?= esc($c['group']) ?></span></td>
              <td><?= esc($c['parent_name'] ?? '-') ?></td>
              <td>
                <button type="button" class="btn btn-sm btn-outline-primary"
                  data-bs-toggle="modal" data-bs-target="#categoryModal"
                  onclick='openCategoryModal(<?= json_encode($c, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                  Edit
                </button>
                <form action="<?= base_url('master/categories/' . $c['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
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

<div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="categoryForm" action="<?= base_url('master/categories') ?>" method="post" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title" id="categoryModalTitle">Tambah Kategori</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Parent Kategori (Opsional)</label>
          <select name="parent_id" id="catParentId" class="form-select">
            <option value="">-- Tidak Ada --</option>
            <?php foreach ($categories as $c): ?>
              <option value="<?= esc($c['id']) ?>"><?= esc($c['code'] . ' - ' . $c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="row">
          <div class="col-md-5 mb-3">
            <label class="form-label">Kode</label>
            <input type="text" name="code" id="catCode" class="form-control" required />
          </div>
          <div class="col-md-7 mb-3">
            <label class="form-label">Grup</label>
            <select name="group" id="catGroup" class="form-select" required>
              <?php foreach (['sipil', 'arsitektur', 'mep', 'gas_medis', 'alkes', 'it', 'lain'] as $g): ?>
                <option value="<?= $g ?>"><?= $g ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Nama Kategori</label>
          <input type="text" name="name" id="catName" class="form-control" required />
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
function openCategoryModal(data = null) {
  const form = document.getElementById('categoryForm');
  const title = document.getElementById('categoryModalTitle');
  if (data) {
    form.action = '<?= base_url('master/categories') ?>/' + data.id + '/update';
    title.textContent = 'Edit Kategori';
    document.getElementById('catParentId').value = data.parent_id || '';
    document.getElementById('catCode').value = data.code;
    document.getElementById('catGroup').value = data.group;
    document.getElementById('catName').value = data.name;
  } else {
    form.action = '<?= base_url('master/categories') ?>';
    title.textContent = 'Tambah Kategori';
    form.reset();
  }
}
</script>
<?= $this->endSection() ?>
