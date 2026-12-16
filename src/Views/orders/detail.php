<?php
/** @var array $order */
$role = $currentUser['role'] ?? '';

$canRefund = in_array(
    $role,
    ['admin', 'manager'],
    true
);

$canCancel = in_array(
    $role,
    ['admin', 'manager', 'cashier'],
    true
);
?>
<div class="no-print">
  <a href="/orders" class="text-[13px] text-muted hover:text-ink mb-4 inline-flex items-center gap-1">← Quay lại danh sách</a>

  <div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-surface rounded-lg border border-line overflow-hidden">
      <div class="px-5 py-4 border-b border-line flex items-center justify-between">
        <div>
          <h3 class="font-display font-bold text-[17px] text-ink">Đơn hàng <?= e($order['code']) ?></h3>
          <div class="text-[12.5px] text-muted"><?= vidate($order['created_at']) ?></div>
        </div>
        <?= order_status_badge($order['status']) ?>
      </div>
      <table class="w-full text-[13.5px]">
        <thead>
          <tr class="bg-[#F0F2F1] text-muted text-left">
            <th class="px-5 py-2.5 font-semibold">Sản phẩm</th>
            <th class="px-5 py-2.5 font-semibold text-right">SL</th>
            <th class="px-5 py-2.5 font-semibold text-right">Đơn giá</th>
            <th class="px-5 py-2.5 font-semibold text-right">Thành tiền</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($order['items'] as $item): ?>
          <tr class="border-b border-[#EDEFEE]">
            <td class="px-5 py-2.5"><?= e($item['product_name']) ?> <span class="text-muted">(<?= e($item['sku']) ?>)</span></td>
            <td class="px-5 py-2.5 text-right tabular"><?= (int) $item['quantity'] ?> <?= e($item['unit']) ?></td>
            <td class="px-5 py-2.5 text-right tabular"><?= money($item['unit_price']) ?></td>
            <td class="px-5 py-2.5 text-right tabular"><?= money($item['subtotal']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <div class="px-5 py-4 border-t border-line space-y-1.5 text-[13.5px]">
        <div class="flex justify-between"><span class="text-muted">Tạm tính</span><span class="tabular"><?= money($order['subtotal']) ?></span></div>
        <div class="flex justify-between"><span class="text-muted">Giảm giá</span><span class="tabular">-<?= money($order['discount']) ?></span></div>
        <div class="flex justify-between"><span class="text-muted">Thuế</span><span class="tabular"><?= money($order['tax']) ?></span></div>
        <div class="flex justify-between text-[15px] font-bold pt-1.5 border-t border-line"><span>Tổng cộng</span><span class="tabular"><?= money($order['total']) ?></span></div>
      </div>
    </div>

    <div class="bg-surface rounded-lg border border-line p-5 space-y-4 self-start">
      <div>
        <div class="text-[12px] text-muted">Khách hàng</div>
        <div class="font-medium text-[14px]"><?= e($order['customer_name'] ?? 'Khách hàng') ?></div>
        <?php if (!empty($order['customer_phone'])): ?><div class="text-[12.5px] text-muted"><?= e($order['customer_phone']) ?></div><?php endif; ?>
      </div>
      <div>
        <div class="text-[12px] text-muted">Nhân viên bán hàng</div>
        <div class="font-medium text-[14px]"><?= e($order['user_name'] ?? '—') ?></div>
      </div>
      <div>
        <div class="text-[12px] text-muted">Phương thức thanh toán</div>
        <div class="font-medium text-[14px]"><?= ['cash' => 'Tiền mặt', 'card' => 'Thẻ', 'transfer' => 'Chuyển khoản'][$order['payment_method']] ?? $order['payment_method'] ?></div>
      </div>
      <?php if (!empty($order['note'])): ?>
            <div>
              <div class="text-[12px] text-muted">Ghi chú</div>
              <div class="text-[13.5px]"><?= e($order['note']) ?></div>
            </div>
            <?php endif; ?>

            <div class="pt-3 border-t border-line space-y-2">
              <button id="btnPrintInvoice" class="w-full h-10 rounded-md border border-line text-[13.5px] font-medium hover:bg-bg">🖨 In hóa đơn</button>
              <?php if ($order['status'] === 'pending' && $canCancel): ?>
        <button
          id="btnCancelOrder"
          data-order-id="<?= $order['id'] ?>"
          class="w-full h-10 rounded-md bg-bad/10 text-bad text-[13.5px] font-semibold hover:bg-bad/20"
        >
          Hủy đơn hàng
        </button>
      <?php endif; ?>
        <?php if ($order['status'] === 'paid' && $canRefund): ?>
          <button id="btnRefundOrder" data-order-id="<?= $order['id'] ?>" class="w-full h-10 rounded-md bg-warn/10 text-warn text-[13.5px] font-semibold hover:bg-warn/20">Hoàn trả đơn hàng</button>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Printable invoice (hidden on screen, shown via @media print) -->
<div class="print-area invoice-k80 hidden">
  <div style="text-align:center;margin-bottom:8px">
    <strong style="font-size:14px">Công Ty TNHH Phong Ngọc</strong><br>
    168 Lý Thường Kiệt, Q.10, TP.HCM<br>
    ĐT: 0281122334
  </div>
  <div style="border-top:1px dashed #000;border-bottom:1px dashed #000;padding:4px 0;margin-bottom:6px">
    Đơn: <?= e($order['code']) ?><br>
    Ngày: <?= vidate($order['created_at']) ?><br>
    NV: <?= e($order['user_name'] ?? '—') ?>
  </div>
  <?php foreach ($order['items'] as $item): ?>
    <div style="display:flex;justify-content:space-between">
      <span><?= e($item['product_name']) ?> x<?= (int) $item['quantity'] ?></span>
      <span><?= money($item['subtotal']) ?></span>
    </div>
  <?php endforeach; ?>
  <div style="border-top:1px dashed #000;margin-top:6px;padding-top:6px;display:flex;justify-content:space-between;font-weight:bold">
    <span>Tổng cộng</span><span><?= money($order['total']) ?></span>
  </div>
  <div style="text-align:center;margin-top:10px">Cảm ơn quý khách đã mua hàng!</div>
</div>

<script>
  window.addEventListener('beforeprint', () => document.querySelector('.invoice-k80').classList.remove('hidden'));
  window.addEventListener('afterprint', () => document.querySelector('.invoice-k80').classList.add('hidden'));
</script>
<script type="module" src="/assets/js/order.js"></script>
