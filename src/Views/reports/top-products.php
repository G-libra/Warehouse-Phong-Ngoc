<?php
/** @var string $from */
/** @var string $to */
/** @var array $topProducts */
/** @var array $slowProducts */
/** @var float $inventoryValue */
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

<div class="bg-surface rounded-lg border border-line p-4 mb-6 inline-flex items-center gap-3">
  <span class="text-[13px] text-muted">Tổng giá trị tồn kho (giá vốn):</span>
  <span class="font-display font-bold text-[17px] tabular"><?= money($inventoryValue) ?></span>
</div>

<div class="grid lg:grid-cols-2 gap-6">
  <div class="bg-surface rounded-lg border border-line overflow-hidden">
    <div class="px-5 py-4 border-b border-line"><h3 class="font-semibold text-[14px]">🔥 Bán chạy nhất</h3></div>
    <canvas id="topChart" height="160" class="p-4"></canvas>
    <table class="w-full text-[13.5px]">
      <thead><tr class="bg-[#F0F2F1] text-muted text-left"><th class="px-5 py-2 font-semibold">Sản phẩm</th><th class="px-5 py-2 font-semibold text-right">SL bán</th><th class="px-5 py-2 font-semibold text-right">Doanh thu</th></tr></thead>
      <tbody>
        <?php foreach ($topProducts as $p): ?>
          <tr class="border-b border-[#EDEFEE]">
            <td class="px-5 py-2"><?= e($p['name']) ?> <span class="text-muted">(<?= e($p['sku']) ?>)</span></td>
            <td class="px-5 py-2 text-right tabular"><?= (int) $p['total_qty'] ?></td>
            <td class="px-5 py-2 text-right tabular"><?= money($p['total_revenue']) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($topProducts)): ?><tr><td colspan="3" class="px-5 py-6 text-center text-muted">Chưa có dữ liệu bán hàng</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="bg-surface rounded-lg border border-line overflow-hidden self-start">
    <div class="px-5 py-4 border-b border-line"><h3 class="font-semibold text-[14px]">🐢 Bán chậm (chưa bán trong kỳ)</h3></div>
    <table class="w-full text-[13.5px]">
      <thead><tr class="bg-[#F0F2F1] text-muted text-left"><th class="px-5 py-2 font-semibold">Sản phẩm</th><th class="px-5 py-2 font-semibold text-right">Tồn kho</th><th class="px-5 py-2 font-semibold text-right">Giá trị tồn</th></tr></thead>
      <tbody>
        <?php foreach ($slowProducts as $p): ?>
          <tr class="border-b border-[#EDEFEE]">
            <td class="px-5 py-2"><?= e($p['name']) ?> <span class="text-muted">(<?= e($p['sku']) ?>)</span></td>
            <td class="px-5 py-2 text-right tabular"><?= (int) $p['quantity'] ?></td>
            <td class="px-5 py-2 text-right tabular"><?= money($p['stock_value']) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($slowProducts)): ?><tr><td colspan="3" class="px-5 py-6 text-center text-muted">Không có sản phẩm bán chậm</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script type="module">
  import { initReportFilters } from '/assets/js/report.js';
  initReportFilters({ base: '/reports/top-products' });

  new Chart(document.getElementById('topChart'), {
    type: 'bar',
    data: {
      labels: <?= json_encode(array_map(fn($p) => mb_strlen($p['name']) > 18 ? mb_substr($p['name'],0,18).'…' : $p['name'], $topProducts)) ?>,
      datasets: [{ label: 'SL bán', data: <?= json_encode(array_map('intval', array_column($topProducts, 'total_qty'))) ?>, backgroundColor: '#1F4B43', borderRadius: 4 }],
    },
    options: { indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true } } },
  });
</script>
