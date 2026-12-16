<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<h4 class="mb-4">Dashboard RAB Rumah Sakit</h4>

<div class="row g-4 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <span class="d-block text-muted mb-1">Total Proyek</span>
        <h3 class="mb-0"><?= esc($totalProjects) ?></h3>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <span class="d-block text-muted mb-1">RAB Draft</span>
        <h3 class="mb-0"><?= esc($draftRabs) ?></h3>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <span class="d-block text-muted mb-1">Menunggu Approval</span>
        <h3 class="mb-0 text-warning"><?= esc($pendingRabs) ?></h3>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <span class="d-block text-muted mb-1">RAB Locked</span>
        <h3 class="mb-0 text-success"><?= esc($lockedRabs) ?></h3>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <span class="text-muted d-block">Total Nilai RAB Disetujui (Locked)</span>
      <h4 class="mb-0 text-primary">Rp <?= number_format($lockedTotal, 0, ',', '.') ?></h4>
    </div>
    <div class="d-flex gap-2">
      <?php if (auth()->user()?->inGroup('admin', 'estimator')): ?>
        <a href="<?= base_url('projects') ?>" class="btn btn-primary">Kelola Proyek</a>
      <?php endif; ?>
      <?php if (auth()->user()?->inGroup('manajer', 'keuangan', 'direktur', 'admin')): ?>
        <a href="<?= base_url('approvals') ?>" class="btn btn-outline-warning">Inbox Approval</a>
      <?php endif; ?>
      <a href="<?= base_url('reports') ?>" class="btn btn-outline-secondary">Laporan</a>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
