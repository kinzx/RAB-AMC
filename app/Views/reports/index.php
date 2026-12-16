<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<h4 class="mb-4">Laporan RAB</h4>

<div class="card">
  <div class="table-responsive text-nowrap">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>Proyek</th>
          <th>Unit</th>
          <th>Tahun</th>
          <th>Versi</th>
          <th>Status</th>
          <th class="text-end">Grand Total</th>
          <th width="200">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rabs)): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data RAB.</td></tr>
        <?php else: ?>
          <?php foreach ($rabs as $r): ?>
            <tr>
              <td><strong><?= esc($r['project_code']) ?></strong> — <?= esc($r['project_name']) ?></td>
              <td><?= esc($r['unit_name']) ?></td>
              <td><?= esc($r['fiscal_year']) ?></td>
              <td>v<?= esc($r['version']) ?></td>
              <td><span class="badge bg-label-primary"><?= esc($r['status']) ?></span></td>
              <td class="text-end">Rp <?= number_format((float) $r['grand_total'], 0, ',', '.') ?></td>
              <td>
                <a href="<?= base_url('reports/rab/' . $r['id']) ?>" class="btn btn-sm btn-outline-primary">Lihat</a>
                <a href="<?= base_url('rab/' . $r['id'] . '/export/excel') ?>" class="btn btn-sm btn-outline-success">XLSX</a>
                <a href="<?= base_url('rab/' . $r['id'] . '/export/pdf') ?>" target="_blank" class="btn btn-sm btn-outline-danger">PDF</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
