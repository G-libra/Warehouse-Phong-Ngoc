<?php
/** @var array $items */
/** @var array $lowStock */
/** @var array $movements */
/** @var float $stockValue */
?>
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
  <div class="text-[13.5px] text-muted">
    Tổng giá trị tồn kho (giá vốn): <span class="font-display font-bold text-ink text-[16px] tabular"><?= money($stockValue) ?></span>
  </div>
  <div class="flex gap-2">
    <a href="/inventory/import" class="h-10 px-4 rounded-md bg-ok/10 text-ok text-[13.5px] font-semibold flex items-center gap-1.5 hover:bg-ok/20">↓ Nhập kho</a>
    <a href="/inventory/export" class="h-10 px-4 rounded-md bg-bad/10 text-bad text-[13.5px] font-semibold flex items-center gap-1.5 hover:bg-bad/20">↑ Xuất kho</a>
    <a href="/inventory/adjust" class="h-10 px-4 rounded-md border border-line text-[13.5px] font-semibold flex items-center gap-1.5 hover:bg-bg">⚖ Kiểm kê</a>
  </div>
</div>

<?php if (!empty($lowStock)): ?>
<div class="bg-bad/5 border border-bad/20 rounded-lg p-4 mb-6">
  <h3 class="font-semibold text-[13.5px] text-bad mb-2">⚠ <?= count($lowStock) ?> Chú ý số lượng hàng</h3>
  <div class="flex flex-wrap gap-2">
    <?php foreach ($lowStock as $item): ?>
      <span class="text-[12.5px] bg-white border border-bad/20 rounded-full px-3 py-1">
        <?= e($item['name']) ?> — còn <span class="font-semibold tabular"><?= (int) $item['quantity'] ?></span>
      </span>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<div class="bg-surface rounded-lg border border-line overflow-hidden mb-6">
  <div class="px-5 py-4 border-b border-line flex items-center justify-between">
    <h3 class="font-semibold text-[14px] text-ink">Tồn kho theo sản phẩm</h3>
    <input id="stockSearch" type="text" placeholder="Tìm sản phẩm..." class="h-9 px-3 rounded-md border border-line text-[13px] outline-none focus:border-accent">
  </div>
  <table id="stockTable" class="display" style="width:100%">
    <thead><tr><th>Ảnh</th><th>SKU</th><th>Sản phẩm</th><th>Vị trí</th><th>Tồn kho</th><th>Định mức</th></tr></thead>
  </table>
</div>

<div class="bg-surface rounded-lg border border-line overflow-hidden">
  <div class="px-5 py-4 border-b border-line flex flex-wrap items-center justify-between gap-3">
    <h3 class="font-semibold text-[14px] text-ink">Lịch sử nhập / xuất kho</h3>
    <div class="flex flex-wrap gap-2 items-center">
      <input type="date" id="filterFrom" class="h-9 px-2 rounded-md border border-line text-[13px] outline-none">
      <span class="text-muted text-[13px]">→</span>
      <input type="date" id="filterTo" class="h-9 px-2 rounded-md border border-line text-[13px] outline-none">
      <select id="filterType" class="h-9 px-2 rounded-md border border-line text-[13px] outline-none">
        <option value="">Tất cả loại</option>
        <option value="IN">Nhập</option>
        <option value="OUT">Xuất</option>
        <option value="ADJUST">Kiểm kê</option>
      </select>
      <button id="btnFilterMovements" class="h-9 px-3 rounded-md bg-brand text-white text-[13px] font-medium">Lọc</button>
    </div>
  </div>
  <table id="movementsTable" class="display" style="width:100%">
    <thead><tr><th>Thời gian</th><th>Sản phẩm</th><th>Loại</th><th>Số lượng</th><th>Phiếu</th><th>Ghi chú</th><th>Người thực hiện</th></tr></thead>
  </table>
</div>

<script type="module" src="/assets/js/inventory.js"></script>
