<?php
/** @var string $from */
/** @var string $to */
/** @var array $rows */
/** @var array $totals */
?>
<form id="reportFilterForm" class="flex flex-wrap items-end gap-3 mb-5">
  <div>
    <label class="block text-[12px] text-muted mb-1">Từ ngày</label>
    <input type="date" name="from" value="<?= e($from) ?>" class="h-10 px-2.5 rounded-md border border-line text-[13.5px] outline-none">
  </div>
  <div>
    <label class="block text-[12px] text-muted mb-1">Đến ngày</label>
    <input type="date" name="to" value="<?= e($to) ?>" class="h-10 px-2.5 rounded-md border border-line text-[13.5px] outline-none">
  </div>
  <button type="submit" class="h-10 px-4 rounded-md bg-brand text-white text-[13.5px] font-medium">Xem báo cáo</button>
  <div class="flex-1"></div>
  <a id="exportExcel" href="#" class="h-10 px-4 rounded-md border border-line text-[13.5px] font-medium hover:bg-bg">Xuất Excel</a>
  <a id="exportPdf" href="#" class="h-10 px-4 rounded-md border border-line text-[13.5px] font-medium hover:bg-bg">Xuất PDF</a>
</form>

<div class="grid grid-cols-3 gap-4 mb-6">
  <div class="bg-surface rounded-lg border border-line p-4">
    <div class="text-[12.5px] text-muted mb-1">Doanh thu</div>
    <div class="font-display font-bold text-[19px] tabular"><?= money($totals['revenue']) ?></div>
  </div>
  <div class="bg-surface rounded-lg border border-line p-4">
    <div class="text-[12.5px] text-muted mb-1">Giá vốn</div>
    <div class="font-display font-bold text-[19px] tabular"><?= money($totals['cost']) ?></div>
  </div>
  <div class="bg-surface rounded-lg border border-ok/30 bg-ok/5 p-4">
    <div class="text-[12.5px] text-ok mb-1">Lợi nhuận</div>
    <div class="font-display font-bold text-[19px] tabular text-ok"><?= money($totals['profit']) ?></div>
  </div>
</div>

<p class="text-[12px] text-muted mb-4">* Lợi nhuận được tính theo giá vốn hiện tại của sản phẩm. Nếu giá vốn đã thay đổi sau khi bán, số liệu quá khứ chỉ là gần đúng.</p>

<div class="bg-surface rounded-lg border border-line p-5 mb-6">
  <canvas id="profitChart" height="90"></canvas>
</div>

<div class="bg-surface rounded-lg border border-line overflow-hidden">
  <table class="w-full text-[13.5px]">
    <thead>
      <tr class="bg-[#F0F2F1] text-muted text-left">
        <th class="px-5 py-2.5 font-semibold">Ngày</th>
        <th class="px-5 py-2.5 font-semibold text-right">Doanh thu</th>
        <th class="px-5 py-2.5 font-semibold text-right">Giá vốn</th>
        <th class="px-5 py-2.5 font-semibold text-right">Lợi nhuận</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr class="border-b border-[#EDEFEE]">
          <td class="px-5 py-2.5"><?= vidate($r['day'], 'd/m/Y') ?></td>
          <td class="px-5 py-2.5 text-right tabular"><?= money($r['revenue']) ?></td>
          <td class="px-5 py-2.5 text-right tabular"><?= money($r['cost']) ?></td>
          <td class="px-5 py-2.5 text-right tabular font-semibold text-ok"><?= money($r['profit']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($rows)): ?>
        <tr><td colspan="4" class="px-5 py-8 text-center text-muted">Không có dữ liệu trong khoảng thời gian này</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<script type="module">
  import { initReportFilters } from '/assets/js/report.js';
  initReportFilters({ base: '/reports/profit' });

  new Chart(document.getElementById('profitChart'), {
    type: 'bar',
    data: {
      labels: <?= json_encode(array_map(fn($r) => date('d/m', strtotime($r['day'])), $rows)) ?>,
      datasets: [
        { label: 'Doanh thu', data: <?= json_encode(array_map('floatval', array_column($rows, 'revenue'))) ?>, backgroundColor: '#1F4B43' },
        { label: 'Giá vốn', data: <?= json_encode(array_map('floatval', array_column($rows, 'cost'))) ?>, backgroundColor: '#B8860B' },
        { label: 'Lợi nhuận', data: <?= json_encode(array_map('floatval', array_column($rows, 'profit'))) ?>, backgroundColor: '#2F7D5B' },
      ],
    },
    options: { scales: { y: { beginAtZero: true } } },
  });
</script>
