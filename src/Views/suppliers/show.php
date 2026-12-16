<?php
/** @var array $supplier */
/** @var array $history */
?>
<a href="/suppliers" class="text-[13px] text-muted hover:text-ink mb-4 inline-flex items-center gap-1">← Quay lại danh sách</a>

<div class="grid lg:grid-cols-3 gap-6">
  <div class="bg-surface rounded-lg border border-line p-5 space-y-3">
    <h3 class="font-semibold text-[15px] text-ink"><?= e($supplier['name']) ?></h3>
    <dl class="text-[13.5px] space-y-2">
      <div class="flex justify-between"><dt class="text-muted">Điện thoại</dt><dd><?= e($supplier['phone'] ?: '—') ?></dd></div>
      <div class="flex justify-between"><dt class="text-muted">Email</dt><dd><?= e($supplier['email'] ?: '—') ?></dd></div>
      <div class="flex justify-between"><dt class="text-muted">Mã số thuế</dt><dd><?= e($supplier['tax_code'] ?: '—') ?></dd></div>
      <div class="flex justify-between gap-3"><dt class="text-muted shrink-0">Địa chỉ</dt><dd class="text-right"><?= e($supplier['address'] ?: '—') ?></dd></div>
    </dl>
  </div>

  <div class="lg:col-span-2 bg-surface rounded-lg border border-line overflow-hidden">
    <div class="px-5 py-4 border-b border-line">
      <h3 class="font-semibold text-[14px] text-ink">Lịch sử nhập hàng</h3>
    </div>
    <table class="w-full text-[13.5px]">
      <thead>
        <tr class="bg-[#F0F2F1] text-muted text-left">
          <th class="px-5 py-2.5 font-semibold">Ngày</th>
          <th class="px-5 py-2.5 font-semibold">Phiếu</th>
          <th class="px-5 py-2.5 font-semibold">Sản phẩm</th>
          <th class="px-5 py-2.5 font-semibold text-right">Số lượng</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($history as $h): ?>
          <tr class="border-b border-[#EDEFEE]">
            <td class="px-5 py-2.5 text-muted"><?= vidate($h['created_at'], 'd/m/Y') ?></td>
            <td class="px-5 py-2.5 tabular"><?= e($h['ref_code']) ?></td>
            <td class="px-5 py-2.5"><?= e($h['product_name']) ?> <span class="text-muted">(<?= e($h['sku']) ?>)</span></td>
            <td class="px-5 py-2.5 text-right tabular text-ok">+<?= (int) $h['quantity'] ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($history)): ?>
          <tr><td colspan="4" class="px-5 py-8 text-center text-muted">Chưa có lịch sử nhập hàng</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
