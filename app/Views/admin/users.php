<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Manajemen User & Role</h4>
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal">
    <i class="bx bx-plus me-1"></i> Tambah User
  </button>
</div>

<div class="card">
  <div class="table-responsive text-nowrap">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>ID</th>
          <th>Username</th>
          <th>Email</th>
          <th>Role Saat Ini</th>
          <th width="260">Ubah Role</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <?php $currentGroups = $u->getGroups(); $currentGroup = $currentGroups[0] ?? ''; ?>
          <tr>
            <td><?= esc($u->id) ?></td>
            <td><strong><?= esc($u->username) ?></strong></td>
            <td><?= esc($u->email) ?></td>
            <td><span class="badge bg-label-primary"><?= esc($currentGroup ?: '-') ?></span></td>
            <td>
              <form action="<?= base_url('admin/users/' . $u->id . '/role') ?>" method="post" class="d-flex gap-2">
                <?= csrf_field() ?>
                <select name="group" class="form-select form-select-sm">
                  <?php foreach ($groups as $g): ?>
                    <option value="<?= esc($g) ?>" <?= $g === $currentGroup ? 'selected' : '' ?>><?= esc($g) ?></option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-sm btn-outline-primary">Simpan</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="<?= base_url('admin/users') ?>" method="post" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title">Tambah User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required />
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required />
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" minlength="8" required />
        </div>
        <div class="mb-3">
          <label class="form-label">Role</label>
          <select name="group" class="form-select" required>
            <?php foreach ($groups as $g): ?>
              <option value="<?= esc($g) ?>"><?= esc($g) ?></option>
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
