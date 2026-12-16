<?php
/** @var array $categories */
?>

<div class="mb-7">

  <div class="rounded-2xl bg-brand overflow-hidden">

    <div class="grid lg:grid-cols-2 gap-6 items-center px-6 py-8 md:px-8 md:py-10">

      <div>

        <div class="text-white/60 text-[12px] font-semibold uppercase tracking-wide mb-2">
          Cửa hàng trực tuyến
        </div>

        <h1 class="font-display font-extrabold text-[28px] md:text-[34px] leading-tight text-white">
          Chào mừng bạn đến cửa hàng
        </h1>

        <p class="mt-3 text-white/75 text-[14px] leading-relaxed max-w-xl">
          Khám phá sản phẩm, chọn mặt hàng bạn cần và thêm vào giỏ hàng.
          Bạn có thể tham quan và mua sắm mà chưa cần tài khoản.
          Khi đặt hàng, hệ thống sẽ yêu cầu đăng ký hoặc đăng nhập tài khoản khách hàng.
        </p>

        <div class="flex flex-wrap gap-2 mt-5">

          <a
            href="/products"
            class="h-10 px-5 rounded-md bg-accent hover:bg-accent-hover text-white text-[13.5px] font-semibold inline-flex items-center justify-center"
          >
            Xem sản phẩm
          </a>

          <a
            href="/cart"
            class="h-10 px-5 rounded-md border border-white/20 bg-white/10 hover:bg-white/15 text-white text-[13.5px] font-semibold inline-flex items-center justify-center"
          >
            🛒 Giỏ hàng
          </a>

        </div>

      </div>


      <div class="hidden lg:flex justify-end">

        <div class="w-56 h-40 rounded-2xl bg-white/10 border border-white/10 flex items-center justify-center text-white/80 text-6xl">
          🛍️
        </div>

      </div>

    </div>

  </div>

</div>


<!-- ================= SEARCH / FILTER ================= -->

<div class="mb-5">

  <div class="flex flex-col md:flex-row gap-3">

    <div class="relative flex-1">

      <input
        id="customerProductSearch"
        type="search"
        placeholder="Tìm tên sản phẩm, SKU..."
        class="w-full h-11 pl-10 pr-3.5 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
      >

      <span
        class="absolute left-3 top-1/2 -translate-y-1/2 text-muted"
      >
        🔎
      </span>

    </div>


    <select
      id="customerCategoryFilter"
      class="h-11 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
    >

      <option value="">
        Tất cả danh mục
      </option>

      <?php foreach ($categories as $category): ?>

        <option value="<?= (int) $category['id'] ?>">
          <?= e($category['name']) ?>
        </option>

      <?php endforeach; ?>

    </select>

  </div>

</div>


<!-- ================= PRODUCT SHOWCASE ================= -->

<div class="flex items-center justify-between mb-4">

  <div>

    <h2 class="font-display font-bold text-[18px] text-ink">
      Sản phẩm
    </h2>

    <p class="text-[12.5px] text-muted mt-0.5">
      Chọn sản phẩm bạn muốn mua.
    </p>

  </div>

</div>


<div
  id="customerProductGrid"
  class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4"
></div>


<div
  id="customerProductEmpty"
  class="hidden bg-surface border border-line rounded-lg p-10 text-center text-muted text-[14px]"
>
  Không tìm thấy sản phẩm phù hợp.
</div>
<div class="flex flex-wrap items-center justify-center gap-3 mt-6">

  <a
    href="/about"
    class="h-10 px-5 rounded-md border border-line bg-surface hover:bg-bg text-[13.5px] font-semibold text-ink inline-flex items-center justify-center"
  >
    Giới thiệu công ty
  </a>

  <a
    href="/contact"
    class="h-10 px-5 rounded-md border border-line bg-surface hover:bg-bg text-[13.5px] font-semibold text-ink inline-flex items-center justify-center"
  >
    Liên hệ
  </a>

</div>


<!-- ================= ORDER FORM / CHECKOUT ================= -->

<div
  id="customerCheckoutModal"
  class="fixed inset-0 z-[60] bg-black/40 hidden items-center justify-center p-4"
>

  <div
    class="bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[92vh] flex flex-col"
  >

    <!-- HEADER -->

    <div class="px-5 py-4 border-b border-line">

      <h3 class="font-semibold text-[17px] text-ink">
        Thông tin đặt hàng
      </h3>

      <p class="text-[12.5px] text-muted mt-1">
        Vui lòng điền đầy đủ thông tin trước khi xác nhận đặt hàng.
      </p>

    </div>


    <!-- BODY -->

    <div class="flex-1 overflow-y-auto p-5">

      <!-- ORDER SUMMARY -->

      <div class="mb-5">

        <div class="text-[12px] font-semibold uppercase tracking-wide text-accent mb-2">
          Sản phẩm trong đơn
        </div>

        <div
          id="customerCheckoutSummary"
          class="bg-bg rounded-md border border-line p-4 text-[13.5px]"
        ></div>

      </div>


      <!-- RECEIVER INFORMATION -->

      <div class="mb-5">

        <div class="text-[12px] font-semibold uppercase tracking-wide text-accent mb-3">
          Thông tin nhận hàng
        </div>


        <div class="grid md:grid-cols-2 gap-4">

          <div>

            <label
              for="customerOrderReceiverName"
              class="block text-[13px] font-medium text-ink mb-1.5"
            >
              Họ và tên người nhận
              <span class="text-bad">*</span>
            </label>

            <input
              id="customerOrderReceiverName"
              name="receiver_name"
              type="text"
              autocomplete="name"
              maxlength="120"
              class="w-full h-11 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
              placeholder="Nhập họ và tên người nhận"
            >

          </div>


          <div>

            <label
              for="customerOrderPhone"
              class="block text-[13px] font-medium text-ink mb-1.5"
            >
              Số điện thoại
              <span class="text-bad">*</span>
            </label>

            <input
              id="customerOrderPhone"
              name="receiver_phone"
              type="tel"
              autocomplete="tel"
              maxlength="30"
              class="w-full h-11 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
              placeholder="Nhập số điện thoại nhận hàng"
            >

          </div>


          <div class="md:col-span-2">

            <label
              for="customerOrderEmail"
              class="block text-[13px] font-medium text-ink mb-1.5"
            >
              Email
            </label>

            <input
              id="customerOrderEmail"
              name="receiver_email"
              type="email"
              autocomplete="email"
              maxlength="190"
              class="w-full h-11 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
              placeholder="Nhập email nhận thông báo đơn hàng"
            >

          </div>


          <div class="md:col-span-2">

            <label
              for="customerOrderAddress"
              class="block text-[13px] font-medium text-ink mb-1.5"
            >
              Địa chỉ nhận hàng
              <span class="text-bad">*</span>
            </label>

            <textarea
              id="customerOrderAddress"
              name="shipping_address"
              rows="3"
              maxlength="500"
              autocomplete="street-address"
              class="w-full px-3 py-2.5 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20 resize-y"
              placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố"
            ></textarea>

          </div>


          <div class="md:col-span-2">

            <label
              for="customerOrderNote"
              class="block text-[13px] font-medium text-ink mb-1.5"
            >
              Ghi chú đơn hàng
            </label>

            <textarea
              id="customerOrderNote"
              name="note"
              rows="3"
              maxlength="1000"
              class="w-full px-3 py-2.5 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20 resize-y"
              placeholder="Ví dụ: Giao giờ hành chính, gọi trước khi giao..."
            ></textarea>

          </div>

        </div>

      </div>


      <!-- PAYMENT METHOD -->

      <div class="mb-5">

        <div class="text-[12px] font-semibold uppercase tracking-wide text-accent mb-3">
          Phương thức thanh toán
        </div>


        <div class="space-y-3">


          <!-- COD -->

          <label
            class="block rounded-lg border border-line p-4 cursor-pointer hover:border-accent/40 transition-colors"
          >

            <div class="flex items-start gap-3">

              <input
                type="radio"
                id="customerPaymentCod"
                name="payment_method"
                value="cod"
                class="mt-1 accent-accent"
                checked
              >

              <div>

                <div class="font-semibold text-[14px] text-ink">
                  Thanh toán khi nhận hàng
                </div>

                <div class="text-[12.5px] text-muted mt-1">
                  Bạn thanh toán khi nhận được đơn hàng.
                </div>

              </div>

            </div>

          </label>


          <!-- ONLINE -->

          <label
            class="block rounded-lg border border-line p-4 cursor-pointer hover:border-accent/40 transition-colors"
          >

            <div class="flex items-start gap-3">

              <input
                type="radio"
                id="customerPaymentOnline"
                name="payment_method"
                value="online"
                class="mt-1 accent-accent"
              >

              <div>

                <div class="font-semibold text-[14px] text-ink">
                  Đặt đơn
                </div>

                <div class="text-[12.5px] text-muted mt-1">
                  Thanh toán trực tuyến trước khi đơn hàng được xử lý.
                </div>

              </div>

            </div>

          </label>


        </div>

      </div>


      <!-- CUSTOMER BANK ACCOUNT -->

      <div
        id="customerOnlinePaymentBox"
        class="hidden mb-5 rounded-lg border border-accent/20 bg-accent/5 p-4"
      >

        <div class="mb-3">

          <div class="font-semibold text-[14px] text-ink">
            Thông tin tài khoản thanh toán
          </div>

          <p class="text-[12px] text-muted mt-1 leading-5">
            Chỉ nhập thông tin nhận diện tài khoản cần thiết.
            Không nhập mật khẩu ngân hàng, mã PIN, OTP, CVV hoặc thông tin đăng nhập ngân hàng.
          </p>

        </div>


        <div class="grid md:grid-cols-2 gap-4">

          <div>

            <label
              for="customerBankName"
              class="block text-[13px] font-medium text-ink mb-1.5"
            >
              Tên ngân hàng
              <span class="text-bad">*</span>
            </label>

            <input
              id="customerBankName"
              name="bank_name"
              type="text"
              maxlength="120"
              class="w-full h-11 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
              placeholder="Ví dụ: MB Bank"
            >

          </div>


          <div>

            <label
              for="customerBankAccount"
              class="block text-[13px] font-medium text-ink mb-1.5"
            >
              Số tài khoản
              <span class="text-bad">*</span>
            </label>

            <input
              id="customerBankAccount"
              name="bank_account"
              type="text"
              inputmode="numeric"
              autocomplete="off"
              maxlength="50"
              class="w-full h-11 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
              placeholder="Nhập số tài khoản"
            >

          </div>


          <div class="md:col-span-2">

            <label
              for="customerBankHolder"
              class="block text-[13px] font-medium text-ink mb-1.5"
            >
              Tên chủ tài khoản
              <span class="text-bad">*</span>
            </label>

            <input
              id="customerBankHolder"
              name="bank_holder"
              type="text"
              autocomplete="name"
              maxlength="120"
              class="w-full h-11 px-3 rounded-md border border-line text-[14px] uppercase outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
              placeholder="Tên chủ tài khoản"
            >

          </div>


          <div class="md:col-span-2 flex items-start gap-2">

            <input
              type="checkbox"
              id="customerSaveBankAccount"
              name="save_bank_account"
              value="1"
              class="mt-1 accent-accent"
            >

            <label
              for="customerSaveBankAccount"
              class="text-[12.5px] text-muted leading-5 cursor-pointer"
            >
              Lưu thông tin tài khoản này cho những lần thanh toán sau.
            </label>

          </div>

        </div>

      </div>


      <!-- TOTAL / WARNING -->

      <div class="border-t border-line pt-4">

        <div class="flex items-center justify-between gap-4">

          <div>

            <div class="text-[12px] text-muted">
              Tổng tiền đơn hàng
            </div>

            <div
              id="customerOrderGrandTotal"
              class="text-[21px] font-bold text-accent mt-1"
            >
              0 ₫
            </div>

          </div>


          <div
            class="text-right text-[12px] text-muted leading-5 max-w-xs"
          >
            Kiểm tra kỹ thông tin nhận hàng và phương thức thanh toán
            trước khi đặt đơn.
          </div>

        </div>

      </div>

    </div>


    <!-- FOOTER -->

    <div class="border-t border-line px-5 py-4">

      <div class="grid grid-cols-2 gap-2">

        <button
          type="button"
          id="btnCancelCustomerCheckout"
          class="h-11 rounded-md border border-line text-[13.5px] font-semibold"
        >
          Hủy
        </button>


        <button
          type="button"
          id="btnConfirmCustomerCheckout"
          class="h-11 rounded-md bg-accent hover:bg-accent-hover text-white text-[13.5px] font-bold"
        >
          Đặt hàng
        </button>

      </div>

    </div>

  </div>

</div>


<script
  type="module"
  src="/assets/js/product.js"
></script>