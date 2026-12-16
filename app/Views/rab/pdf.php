<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <title>RAB <?= esc($rab['project_code']) ?> v<?= esc($rab['version']) ?></title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
    h2 { margin: 0 0 4px 0; }
    .meta { margin-bottom: 14px; font-size: 10px; color: #555; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
    th, td { border: 1px solid #ccc; padding: 5px 6px; }
    th { background: #f2f2f2; text-align: left; }
    .num { text-align: right; }
    .total-box { width: 45%; margin-left: auto; }
  </style>
</head>
<body>
  <h2>Rencana Anggaran Biaya (RAB)</h2>
  <div class="meta">
    Proyek: <strong><?= esc($rab['project_code'] . ' - ' . $rab['project_name']) ?></strong><br />
    Unit: <?= esc($rab['hospital_name'] . ' / ' . $rab['unit_name']) ?> |
    Tahun: <?= esc($rab['fiscal_year']) ?> |
    Versi: v<?= esc($rab['version']) ?> (<?= esc($rab['status']) ?>)
  </div>

  <table>
    <thead>
      <tr>
        <th width="28">No</th>
        <th>Kategori</th>
        <th>Uraian Pekerjaan</th>
        <th class="num" width="55">Vol</th>
        <th width="50">Sat</th>
        <th class="num" width="95">Harga Satuan</th>
        <th class="num" width="105">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $i => $it): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= esc($it['category_name']) ?></td>
          <td><?= esc($it['description']) ?></td>
          <td class="num"><?= number_format((float) $it['volume'], 2, ',', '.') ?></td>
          <td><?= esc($it['unit']) ?></td>
          <td class="num">Rp <?= number_format((float) $it['unit_price'], 0, ',', '.') ?></td>
          <td class="num">Rp <?= number_format((float) $it['subtotal'], 0, ',', '.') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <table class="total-box">
    <tr><td>Subtotal</td><td class="num">Rp <?= number_format((float) $rab['subtotal'], 0, ',', '.') ?></td></tr>
    <tr><td>Overhead (<?= esc($rab['overhead_pct']) ?>%)</td><td class="num">Rp <?= number_format((float) $rab['overhead_amt'], 0, ',', '.') ?></td></tr>
    <tr><td>Contingency (<?= esc($rab['contingency_pct']) ?>%)</td><td class="num">Rp <?= number_format((float) $rab['contingency_amt'], 0, ',', '.') ?></td></tr>
    <tr><td>PPN (<?= esc($rab['tax_pct']) ?>%)</td><td class="num">Rp <?= number_format((float) $rab['tax_amt'], 0, ',', '.') ?></td></tr>
    <tr><th>Grand Total</th><th class="num">Rp <?= number_format((float) $rab['grand_total'], 0, ',', '.') ?></th></tr>
  </table>
</body>
</html>
