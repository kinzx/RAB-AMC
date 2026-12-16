<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<h4 class="mb-4">Audit Log</h4>

<div class="card">
  <div class="table-responsive text-nowrap">
    <table class="table table-sm table-hover">
      <thead>
        <tr>
          <th>Waktu</th>
          <th>User</th>
          <th>Aksi</th>
          <th>Entitas</th>
          <th>ID</th>
          <th>IP</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($logs)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">Belum ada log aktivitas.</td></tr>
        <?php else: ?>
          <?php foreach ($logs as $log): ?>
            <tr>
              <td><?= esc($log['created_at']) ?></td>
              <td><?= esc($log['username'] ?? '-') ?></td>
              <td><code><?= esc($log['action']) ?></code></td>
              <td><?= esc($log['entity']) ?></td>
              <td><?= esc($log['entity_id'] ?? '-') ?></td>
              <td><?= esc($log['ip'] ?? '-') ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
