<?php
/** @var array $filters */
$role = $currentUser['role'] ?? '';
$canRefund = in_array($role, ['admin', 'manager'], true);
?>
<div class="flex flex-wrap items-end gap-3 mb-5">
  <div>
    <label class="block text-[12px] text-muted mb-1">Từ ngày</label>
    <input type="date" id="filterFrom" value="<?= e($filters['from'] ?? '') ?>" class="h-10 px-2.5 rounded-md border border-line text-[13.5px] outline-none">
  </div>
  <div>
    <label class="block text-[12px] text-muted mb-1">Đến ngày</label>
    <input type="date" id="filterTo" value="<?= e($filters['to'] ?? '') ?>" class="h-10 px-2.5 rounded-md border border-line text-[13.5px] outline-none">
  </div>
  <div>
    <label class="block text-[12px] text-muted mb-1">Trạng thái</label>
    <select id="filterStatus" class="h-10 px-2.5 rounded-md border border-line text-[13.5px] outline-none">
      <option value="">Tất cả</option>
      <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Chờ xử lý</option>
      <option value="paid" <?= ($filters['status'] ?? '') === 'paid' ? 'selected' : '' ?>>Đã thanh toán</option>
      <option value="cancelled" <?= ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
      <option value="refunded" <?= ($filters['status'] ?? '') === 'refunded' ? 'selected' : '' ?>>Đã hoàn trả</option>
    </select>
  </div>
  <button id="btnFilterOrders" class="h-10 px-4 rounded-md bg-brand text-white text-[13.5px] font-medium">Lọc</button>
</div>

<div class="bg-surface rounded-lg border border-line overflow-hidden">
  <table id="ordersTable" class="display" style="width:100%">
    <thead>
      <tr>
        <th>Mã đơn</th><th>Ngày</th><th>Khách hàng</th><th>Nhân viên</th>
        <th>Trạng thái</th><th>Tổng tiền</th><th>Thao tác</th>
      </tr>
    </thead>
  </table>
</div>

<script>
  window.ORDERS_CONTEXT = { canRefund: <?= $canRefund ? 'true' : 'false' ?> };
</script>
<script type="module" src="/assets/js/order.js"></script>
