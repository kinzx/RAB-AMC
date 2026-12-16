<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Master Item Harga</h4>
  <div class="d-flex gap-2">
    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#importModal">
      <i class="bx bx-upload me-1"></i> Import Excel
    </button>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#priceModal" onclick="openPriceModal()">
      <i class="bx bx-plus me-1"></i> Tambah Item
    </button>
  </div>
</div>

<div class="card">
  <div class="table-responsive text-nowrap">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Nama Item</th>
          <th>Kategori</th>
          <th>Satuan</th>
          <th class="text-end">Harga Dasar</th>
          <th>Sumber</th>
          <th width="190">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($items)): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data item harga.</td></tr>
        <?php else: ?>
          <?php foreach ($items as $it): ?>
            <tr>
              <td><code><?= esc($it['code']) ?></code></td>
              <td><?= esc($it['name']) ?></td>
              <td><?= esc($it['category_name']) ?></td>
              <td><?= esc($it['unit']) ?></td>
              <td class="text-end">Rp <?= number_format((float) $it['base_price'], 0, ',', '.') ?></td>
              <td><span class="badge bg-label-info"><?= esc($it['source']) ?></span></td>
              <td>
                <button type="button" class="btn btn-sm btn-outline-secondary"
                  data-bs-toggle="modal" data-bs-target="#historyModal"
                  onclick="loadHistory(<?= (int) $it['id'] ?>, '<?= esc($it['name'], 'js') ?>')">
                  Histori
                </button>
                <button type="button" class="btn btn-sm btn-outline-primary"
                  data-bs-toggle="modal" data-bs-target="#priceModal"
                  onclick='openPriceModal(<?= json_encode($it, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                  Edit
                </button>
                <form action="<?= base_url('master/price-items/' . $it['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus item ini?')">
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

<div class="modal fade" id="priceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="priceForm" action="<?= base_url('master/price-items') ?>" method="post" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title" id="priceModalTitle">Tambah Item Harga</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-5 mb-3">
            <label class="form-label">Kode</label>
            <input type="text" name="code" id="piCode" class="form-control" required />
          </div>
          <div class="col-md-7 mb-3">
            <label class="form-label">Kategori</label>
            <select name="category_id" id="piCategoryId" class="form-select" required>
              <?php foreach ($categories as $c): ?>
                <option value="<?= esc($c['id']) ?>"><?= esc($c['code'] . ' - ' . $c['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Nama Item</label>
          <input type="text" name="name" id="piName" class="form-control" required />
        </div>
        <div class="row">
          <div class="col-md-4 mb-3">
            <label class="form-label">Satuan</label>
            <input type="text" name="unit" id="piUnit" class="form-control" placeholder="m2 / unit / ls" required />
          </div>
          <div class="col-md-5 mb-3">
            <label class="form-label">Harga Dasar</label>
            <input type="number" step="0.01" min="0" name="base_price" id="piPrice" class="form-control" required />
          </div>
          <div class="col-md-3 mb-3">
            <label class="form-label">Sumber</label>
            <select name="source" id="piSource" class="form-select" required>
              <option value="internal">internal</option>
              <option value="vendor">vendor</option>
              <option value="ahsp">ahsp</option>
            </select>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Vendor (Opsional)</label>
          <select name="vendor_id" id="piVendorId" class="form-select">
            <option value="">-- Tidak Ada --</option>
            <?php foreach ($vendors as $v): ?>
              <option value="<?= esc($v['id']) ?>"><?= esc($v['name']) ?></option>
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

<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="<?= base_url('master/price-items/import') ?>" method="post" enctype="multipart/form-data" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title">Import Harga (Excel / CSV)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="small text-muted">Urutan kolom baris header: <code>code | name | category_code | unit | base_price | source</code></p>
        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required />
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Upload</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="historyModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="historyModalTitle">Histori Harga</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <table class="table table-sm">
          <thead>
            <tr>
              <th>Tanggal</th>
              <th class="text-end">Harga Lama</th>
              <th class="text-end">Harga Baru</th>
              <th>Diubah Oleh</th>
            </tr>
          </thead>
          <tbody id="historyBody"></tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function openPriceModal(data = null) {
  const form = document.getElementById('priceForm');
  const title = document.getElementById('priceModalTitle');
  if (data) {
    form.action = '<?= base_url('master/price-items') ?>/' + data.id + '/update';
    title.textContent = 'Edit Item Harga';
    document.getElementById('piCode').value = data.code;
    document.getElementById('piCategoryId').value = data.category_id;
    document.getElementById('piName').value = data.name;
    document.getElementById('piUnit').value = data.unit;
    document.getElementById('piPrice').value = data.base_price;
    document.getElementById('piSource').value = data.source;
    document.getElementById('piVendorId').value = data.vendor_id || '';
  } else {
    form.action = '<?= base_url('master/price-items') ?>';
    title.textContent = 'Tambah Item Harga';
    form.reset();
  }
}

async function loadHistory(id, name) {
  document.getElementById('historyModalTitle').textContent = 'Histori: ' + name;
  const tbody = document.getElementById('historyBody');
  tbody.innerHTML = '<tr><td colspan="4" class="text-center">Memuat...</td></tr>';
  const res = await fetch('<?= base_url('master/price-items') ?>/' + id + '/histories');
  const rows = await res.json();
  if (!rows.length) {
    tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">Belum ada histori.</td></tr>';
    return;
  }
  tbody.innerHTML = rows.map(r => `
    <tr>
      <td>${r.changed_at}</td>
      <td class="text-end">Rp ${Number(r.old_price).toLocaleString('id-ID')}</td>
      <td class="text-end">Rp ${Number(r.new_price).toLocaleString('id-ID')}</td>
      <td>${r.changed_by_name || '-'}</td>
    </tr>
  `).join('');
}
</script>
<?= $this->endSection() ?>
