<?php
/** @var array $categories */
/** @var array $products */
/** @var array $paymentSettings */
?>

<div
  x-data="posApp()"
  x-init="init()"
  @keydown.window="handleKey($event)"
  class="flex h-full"
>

  <!-- ================= LEFT 70%: PRODUCT GRID ================= -->
  <div class="w-[70%] flex flex-col border-r border-line bg-bg">

    <div class="p-4 border-b border-line bg-surface shrink-0">

      <input
        x-ref="scanInput"
        x-model="search"
        @input.debounce.250ms="loadProducts()"
        @keydown.enter.prevent="onScanEnter()"
        placeholder="Quét mã vạch hoặc tìm sản phẩm (F2: Thanh toán · F4: Hủy đơn · ESC: Xóa tìm kiếm)"
        autofocus
        class="w-full h-12 px-4 rounded-md border border-line text-[15px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
      >

      <div class="flex gap-2 mt-3 overflow-x-auto pb-1">

        <button
          @click="setCategory(null)"
          :class="
            categoryId === null
              ? 'bg-brand text-white'
              : 'bg-white text-ink border border-line'
          "
          class="shrink-0 px-3.5 py-1.5 rounded-full text-[13px] font-medium"
        >
          Tất cả
        </button>

        <?php foreach ($categories as $c): ?>

          <button
            @click="setCategory(<?= $c['id'] ?>)"
            :class="
              categoryId === <?= $c['id'] ?>
                ? 'bg-brand text-white'
                : 'bg-white text-ink border border-line'
            "
            class="shrink-0 px-3.5 py-1.5 rounded-full text-[13px] font-medium"
          >
            <?= e($c['name']) ?>
          </button>

        <?php endforeach; ?>

      </div>
    </div>

    <div class="flex-1 overflow-y-auto p-4 pos-scrollbar">

      <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3">

        <template
          x-for="p in products"
          :key="p.id"
        >

          <button
            @click="addToCart(p)"
            :disabled="p.quantity <= 0"
            class="bg-white rounded-lg border border-line p-3 text-left hover:border-accent hover:shadow-sm transition disabled:opacity-40 disabled:cursor-not-allowed"
          >

            <div
              class="w-full aspect-square rounded-md bg-bg mb-2 overflow-hidden flex items-center justify-center"
            >

              <img
                x-show="p.image_url"
                :src="p.image_url"
                class="w-full h-full object-cover"
              >

              <span
                x-show="!p.image_url"
                class="text-muted text-[11px]"
                x-text="p.unit"
              ></span>

            </div>

            <div
              class="text-[13px] font-medium text-ink leading-snug line-clamp-2"
              x-text="p.name"
            ></div>

            <div class="flex items-center justify-between mt-1.5">

              <span
                class="text-[13.5px] font-bold text-accent tabular"
                x-text="formatMoney(p.sell_price)"
              ></span>

              <span
                class="text-[11px] tabular"
                :class="
                  p.quantity <= 0
                    ? 'text-bad'
                    : 'text-muted'
                "
                x-text="'Tồn: ' + p.quantity"
              ></span>

            </div>

          </button>

        </template>

      </div>

      <div
        x-show="!products.length"
        class="text-center text-muted py-16 text-[14px]"
      >
        Không tìm thấy sản phẩm phù hợp
      </div>

    </div>

  </div>


  <!-- ================= RIGHT 30%: CART ================= -->
  <div class="w-[30%] flex flex-col bg-surface">

    <!-- Customer -->
    <div class="p-4 border-b border-line shrink-0">

      <label class="block text-[12px] text-muted mb-1">
        Khách hàng
      </label>

      <div class="relative">

        <input
          x-model="customerQuery"
          @input.debounce.250ms="searchCustomers()"
          @focus="showCustomerList = true"
          placeholder="(có thể để trống)"
          class="w-full h-10 px-3 rounded-md border border-line text-[13.5px] outline-none focus:border-accent"
        >

        <div
          x-show="showCustomerList && customerResults.length"
          @click.outside="showCustomerList=false"
          x-cloak
          class="absolute z-20 mt-1 w-full bg-white border border-line rounded-md shadow-lg max-h-48 overflow-y-auto"
        >

          <template
            x-for="c in customerResults"
            :key="c.id"
          >

            <button
              type="button"
              @click="selectCustomer(c)"
              class="w-full text-left px-3 py-2 hover:bg-bg text-[13px] border-b border-[#EDEFEE] last:border-0"
            >

              <span
                x-text="c.name"
              ></span>

              <span
                class="text-muted"
                x-text="c.phone ? '· ' + c.phone : ''"
              ></span>

            </button>

          </template>

        </div>

      </div>

      <div
        x-show="customer"
        class="mt-1.5 flex items-center justify-between text-[12.5px] bg-accent/10 text-accent rounded-md px-2.5 py-1"
      >

        <span
          x-text="customer?.name"
        ></span>

        <button
          @click="customer=null; customerQuery=''"
          class="font-bold"
        >
          ✕
        </button>

      </div>

    </div>


    <!-- Cart -->
    <div class="flex-1 overflow-y-auto pos-scrollbar">

      <template
        x-for="(item, idx) in cart"
        :key="item.product_id"
      >

        <div class="px-4 py-3 border-b border-[#EDEFEE] flex items-center gap-2">

          <div class="flex-1 min-w-0">

            <div
              class="text-[13px] font-medium text-ink truncate"
              x-text="item.name"
            ></div>

            <div
              class="text-[12px] text-muted tabular"
              x-text="formatMoney(item.unit_price) + ' / ' + item.unit"
            ></div>

          </div>

          <div class="flex items-center gap-1.5 shrink-0">

            <button
              @click="changeQty(idx, -1)"
              class="w-6 h-6 rounded border border-line text-[13px]"
            >
              −
            </button>

            <input
              type="number"
              min="1"
              x-model.number="item.quantity"
              @change="clampQty(idx)"
              class="w-10 h-6 text-center text-[13px] border border-line rounded tabular"
            >

            <button
              @click="changeQty(idx, 1)"
              class="w-6 h-6 rounded border border-line text-[13px]"
            >
              +
            </button>

          </div>

          <div
            class="w-20 text-right text-[13px] font-semibold tabular"
            x-text="formatMoney(item.quantity * item.unit_price)"
          ></div>

          <button
            @click="cart.splice(idx,1)"
            class="text-bad text-[13px] shrink-0"
          >
            ✕
          </button>

        </div>

      </template>

      <div
        x-show="!cart.length"
        class="text-center text-muted py-12 text-[13.5px]"
      >
        Giỏ hàng trống
        <br>
        <span class="text-[12px]">
          Chọn sản phẩm hoặc quét mã vạch
        </span>
      </div>

    </div>


    <!-- Checkout -->
    <div class="border-t border-line p-4 space-y-3 shrink-0">

      <div class="flex items-center gap-2">

        <label class="text-[13px] text-muted shrink-0">
          Giảm giá (₫)
        </label>

        <input
          type="number"
          min="0"
          x-model.number="discount"
          class="flex-1 h-9 px-2.5 rounded-md border border-line text-[13.5px] text-right tabular"
        >

      </div>

      <!-- Payment methods -->
      <div class="grid grid-cols-3 gap-2">

        <button
          @click="paymentMethod='cash'"
          :class="
            paymentMethod === 'cash'
              ? 'bg-brand text-white'
              : 'bg-bg text-ink'
          "
          class="h-9 rounded-md text-[12.5px] font-medium"
        >
          Tiền mặt
        </button>

        <button
          @click="paymentMethod='card'"
          :class="
            paymentMethod === 'card'
              ? 'bg-brand text-white'
              : 'bg-bg text-ink'
          "
          class="h-9 rounded-md text-[12.5px] font-medium"
        >
          Thẻ
        </button>

        <button
          @click="paymentMethod='transfer'"
          :class="
            paymentMethod === 'transfer'
              ? 'bg-brand text-white'
              : 'bg-bg text-ink'
          "
          class="h-9 rounded-md text-[12.5px] font-medium"
        >
          Chuyển khoản
        </button>

      </div>


      <!-- Totals -->
      <div class="space-y-1 pt-2 border-t border-line text-[13.5px]">

        <div class="flex justify-between text-muted">

          <span>
            Tạm tính
          </span>

          <span
            class="tabular"
            x-text="formatMoney(subtotal())"
          ></span>

        </div>

        <div class="flex justify-between text-muted">

          <span>
            Giảm giá
          </span>

          <span class="tabular">
            -
            <span
              x-text="formatMoney(discount)"
            ></span>
          </span>

        </div>

        <div
          class="flex justify-between text-[20px] font-display font-extrabold text-ink"
        >

          <span>
            Tổng
          </span>

          <span
            class="tabular"
            x-text="formatMoney(total())"
          ></span>

        </div>

      </div>


      <!-- Checkout buttons -->
      <div class="grid grid-cols-2 gap-2 pt-1">

        <button
          @click="clearCart()"
          class="h-11 rounded-md border border-line text-[13.5px] font-semibold text-bad"
        >
          Hủy đơn (F4)
        </button>

        <button
          @click="checkout()"
          :disabled="!cart.length || checking"
          class="h-11 rounded-md bg-accent hover:bg-accent-hover disabled:opacity-40 text-white text-[14px] font-bold"
        >
          Thanh toán (F2)
        </button>

      </div>

    </div>

  </div>

</div>


<!-- ================= TRANSFER PAYMENT MODAL ================= -->
<div
  id="transferQrModal"
  class="fixed inset-0 z-[9999] bg-black/50 hidden items-center justify-center p-4"
>

  <div
    class="bg-white rounded-xl shadow-2xl w-full max-w-md max-h-[90vh] overflow-y-auto"
  >

    <!-- Header -->
    <div class="px-5 py-4 border-b border-line">

      <div class="flex items-center justify-between">

        <div>

          <h3 class="text-[17px] font-bold text-ink">
            Thanh toán chuyển khoản
          </h3>

          <p class="text-[12.5px] text-muted mt-0.5">
            Quét mã QR để chuyển khoản
          </p>

        </div>

        <button
          type="button"
          id="btnCloseTransferQr"
          class="w-8 h-8 rounded-md hover:bg-bg text-muted text-[18px]"
        >
          ×
        </button>

      </div>

    </div>


    <!-- Body -->
    <div class="p-5">

      <!-- QR ngân hàng cố định -->
      <div class="flex justify-center mb-4">

        <div class="bg-white border border-line rounded-lg p-2">

          <img
            src="/assets/images/bank-qr.png"
            alt="QR tài khoản ngân hàng"
            class="w-56 h-56 object-contain"
          >

        </div>

      </div>


      <!-- Bank information -->
      <div class="space-y-2.5 text-[13.5px]">

        <div class="flex justify-between gap-4">

          <span class="text-muted">
            Ngân hàng
          </span>

          <span
            id="transferBankName"
            class="font-semibold text-right"
          >
            —
          </span>

        </div>


        <div class="flex justify-between gap-4">

          <span class="text-muted">
            Số tài khoản
          </span>

          <span
            id="transferAccountNumber"
            class="font-semibold tabular"
          >
            —
          </span>

        </div>


        <div class="flex justify-between gap-4">

          <span class="text-muted">
            Chủ tài khoản
          </span>

          <span
            id="transferAccountName"
            class="font-semibold text-right"
          >
            —
          </span>

        </div>


        <div
          class="border-t border-line pt-2.5 flex justify-between items-center"
        >

          <span class="text-muted">
            Số tiền cần chuyển
          </span>

          <span
            id="transferAmount"
            class="text-[18px] font-bold text-accent tabular"
          >
            0 ₫
          </span>

        </div>


        <div>

          <div class="text-muted mb-1">
            Nội dung chuyển khoản
          </div>

          <div
            id="transferReference"
            class="rounded-md bg-bg border border-line px-3 py-2 font-semibold tabular break-all"
          >
            —
          </div>

        </div>

      </div>


      <!-- Warning -->
      <div
        class="mt-3 rounded-md bg-warn/10 text-warn px-3 py-2 text-[12px] leading-5"
      >
        Chỉ bấm
        <strong>“Đã nhận tiền - Hoàn tất”</strong>
        sau khi đã kiểm tra tài khoản ngân hàng và xác nhận khách đã chuyển đủ tiền.
      </div>


      <!-- Buttons -->
      <div class="grid grid-cols-2 gap-2 mt-4">

        <button
          type="button"
          id="btnCancelTransferQr"
          class="h-11 rounded-md border border-line text-[13.5px] font-semibold"
        >
          Hủy
        </button>

        <button
          type="button"
          id="btnConfirmTransfer"
          class="h-11 rounded-md bg-accent hover:bg-accent-hover text-white text-[13.5px] font-bold"
        >
          Đã nhận tiền - Hoàn tất
        </button>

      </div>

    </div>

  </div>

</div>


<!-- Printable invoice after checkout -->
<div
  id="lastInvoice"
  class="print-area invoice-k80 hidden"
></div>


<script>
  window.POS_DATA = {
    products: <?= json_encode(
      $products,
      JSON_UNESCAPED_UNICODE
      | JSON_UNESCAPED_SLASHES
      | JSON_HEX_TAG
      | JSON_HEX_AMP
      | JSON_HEX_APOS
      | JSON_HEX_QUOT
    ) ?>
  };

  window.POS_PAYMENT = {
    bankName: <?= json_encode(
      $paymentSettings['bank_name'] ?? '',
      JSON_UNESCAPED_UNICODE
    ) ?>,

    bankBin: <?= json_encode(
      $paymentSettings['bank_bin'] ?? ''
    ) ?>,

    accountNumber: <?= json_encode(
      $paymentSettings['bank_account_number'] ?? ''
    ) ?>,

    accountName: <?= json_encode(
      $paymentSettings['bank_account_name'] ?? '',
      JSON_UNESCAPED_UNICODE
    ) ?>,

    notePrefix: <?= json_encode(
      $paymentSettings['bank_transfer_note_prefix'] ?? 'THANHTOAN',
      JSON_UNESCAPED_UNICODE
    ) ?>,
  };
</script>