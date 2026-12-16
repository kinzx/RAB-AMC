<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<h4 class="mb-4">Inbox Approval RAB</h4>

<div class="card">
  <div class="table-responsive text-nowrap">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>Proyek</th>
          <th>Versi</th>
          <th>Level</th>
          <th>Status RAB</th>
          <th class="text-end">Grand Total</th>
          <th>Diajukan</th>
          <th width="100">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($items)): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada RAB menunggu approval Anda.</td></tr>
        <?php else: ?>
          <?php foreach ($items as $it): ?>
            <tr>
              <td><strong><?= esc($it['project_code']) ?></strong> — <?= esc($it['project_name']) ?></td>
              <td>v<?= esc($it['version']) ?></td>
              <td><span class="badge bg-label-warning">Level <?= esc($it['level']) ?></span></td>
              <td><span class="badge bg-label-info"><?= esc($it['rab_status']) ?></span></td>
              <td class="text-end">Rp <?= number_format((float) $it['grand_total'], 0, ',', '.') ?></td>
              <td><?= esc($it['submitted_at'] ?? '-') ?></td>
              <td>
                <a href="<?= base_url('approvals/' . $it['rab_header_id']) ?>" class="btn btn-sm btn-primary">Review</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
