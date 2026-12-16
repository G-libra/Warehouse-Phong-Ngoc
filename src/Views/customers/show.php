<?php
/** @var array $customer */
/** @var array $orders */
?>
<a href="/customers" class="text-[13px] text-muted hover:text-ink mb-4 inline-flex items-center gap-1">← Quay lại danh sách</a>

<div class="grid lg:grid-cols-3 gap-6">
  <div class="bg-surface rounded-lg border border-line p-5 space-y-4">
    <h3 class="font-semibold text-[15px] text-ink"><?= e($customer['name']) ?></h3>
    <dl class="text-[13.5px] space-y-2">
      <div class="flex justify-between"><dt class="text-muted">Điện thoại</dt><dd><?= e($customer['phone'] ?: '—') ?></dd></div>
      <div class="flex justify-between"><dt class="text-muted">Email</dt><dd><?= e($customer['email'] ?: '—') ?></dd></div>
      <div class="flex justify-between gap-3"><dt class="text-muted shrink-0">Địa chỉ</dt><dd class="text-right"><?= e($customer['address'] ?: '—') ?></dd></div>
    </dl>
    <div class="grid grid-cols-2 gap-3 pt-3 border-t border-line">
      <div>
        <div class="text-[12px] text-muted">Tổng chi tiêu</div>
        <div class="font-display font-bold text-[18px] tabular"><?= money($customer['total_spent']) ?></div>
      </div>
      <div>
        <div class="text-[12px] text-muted">Điểm tích lũy</div>
        <div class="font-display font-bold text-[18px] tabular text-accent"><?= (int) $customer['loyalty_points'] ?></div>
      </div>
    </div>
  </div>

  <div class="lg:col-span-2 bg-surface rounded-lg border border-line overflow-hidden">
    <div class="px-5 py-4 border-b border-line">
      <h3 class="font-semibold text-[14px] text-ink">Lịch sử mua hàng</h3>
    </div>
    <table class="w-full text-[13.5px]">
      <thead>
        <tr class="bg-[#F0F2F1] text-muted text-left">
          <th class="px-5 py-2.5 font-semibold">Mã đơn</th>
          <th class="px-5 py-2.5 font-semibold">Ngày</th>
          <th class="px-5 py-2.5 font-semibold">Trạng thái</th>
          <th class="px-5 py-2.5 font-semibold text-right">Tổng tiền</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
          <tr class="border-b border-[#EDEFEE]">
            <td class="px-5 py-2.5"><a href="/orders/<?= $o['id'] ?>" class="text-accent font-medium hover:underline"><?= e($o['code']) ?></a></td>
            <td class="px-5 py-2.5 text-muted"><?= vidate($o['created_at'], 'd/m/Y') ?></td>
            <td class="px-5 py-2.5"><?= order_status_badge($o['status']) ?></td>
            <td class="px-5 py-2.5 text-right tabular"><?= money($o['total']) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($orders)): ?>
          <tr><td colspan="4" class="px-5 py-8 text-center text-muted">Khách hàng chưa có đơn hàng nào</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
