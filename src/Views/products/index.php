<?php
/** @var array $result */
/** @var array $categories */
/** @var array $filters */

$currentUserRole = $currentUser['role'] ?? '';

$canEdit = in_array(
    $currentUserRole,
    ['admin', 'manager'],
    true
);

$isCustomer = in_array(
    $currentUserRole,
    ['', 'customer'],
    true
);
?>

<?php if ($isCustomer): ?>

<div class="mb-6">
  <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">

    <div class="flex flex-col gap-1">
      <h1 class="font-display font-bold text-[22px] text-ink">
        Sản phẩm
      </h1>

      <p class="text-[13px] text-muted">
        Tìm kiếm và chọn sản phẩm bạn muốn mua.
      </p>
    </div>

    <!-- Cart page -->
    <a
      href="/cart"
      id="customerCartLink"
      class="inline-flex items-center justify-center gap-2 h-10 px-5 rounded-md bg-brand hover:bg-brand-dark text-white text-[13.5px] font-semibold transition-colors"
    >
      <span aria-hidden="true">🛒</span>
      <span>Giỏ hàng</span>
    </a>

  </div>
</div>


<!-- ================= CUSTOMER PRODUCT FILTER ================= -->

<div class="flex flex-col md:flex-row gap-3 mb-5">

  <div class="relative flex-1">

    <input
      id="customerProductSearch"
      type="search"
      placeholder="Tìm tên sản phẩm, SKU..."
      class="w-full h-11 pl-10 pr-3.5 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
    >

    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-muted">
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

    <?php foreach ($categories as $c): ?>

      <option value="<?= (int) $c['id'] ?>">
        <?= e($c['name']) ?>
      </option>

    <?php endforeach; ?>

  </select>

</div>


<!-- ================= CUSTOMER PRODUCT GRID ================= -->

<div
  id="customerProductGrid"
  class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4"
></div>


<!-- ================= CUSTOMER PRODUCT EMPTY ================= -->

<div
  id="customerProductEmpty"
  class="hidden py-12 text-center text-muted text-[13.5px]"
>
  Không tìm thấy sản phẩm phù hợp.
</div>


<!-- ================= CUSTOMER CHECKOUT MODAL ================= -->

<div
  id="customerCheckoutModal"
  class="fixed inset-0 z-[60] bg-black/40 hidden items-center justify-center p-4"
>

  <div
    class="bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[92vh] overflow-hidden flex flex-col"
  >

    <!-- Header -->

    <div
      class="px-5 py-4 border-b border-line flex items-center justify-between shrink-0"
    >

      <div>

        <h3 class="font-semibold text-[17px] text-ink">
          Đặt hàng
        </h3>

        <p class="text-[12.5px] text-muted mt-1">
          Nhập thông tin nhận hàng và chọn phương thức thanh toán.
        </p>

      </div>

      <button
        type="button"
        id="btnCancelCustomerCheckout"
        class="w-8 h-8 rounded-md hover:bg-bg text-muted"
        aria-label="Đóng"
      >
        ✕
      </button>

    </div>


    <!-- Body -->

    <div class="flex-1 overflow-y-auto p-5 space-y-5">

      <!-- Order summary -->

      <div>

        <div class="text-[13px] font-semibold text-ink mb-2">
          Sản phẩm trong đơn
        </div>

        <div
          id="customerCheckoutSummary"
          class="bg-bg rounded-md p-4 text-[13.5px]"
        ></div>

        <div
          class="flex items-center justify-between mt-3 px-1"
        >

          <span class="text-[13px] text-muted">
            Tổng thanh toán
          </span>

          <strong
            id="customerOrderGrandTotal"
            class="text-[19px] text-accent"
          >
            0 ₫
          </strong>

        </div>

      </div>


      <!-- Receiver information -->

      <div>

        <div class="text-[13px] font-semibold text-ink mb-3">
          Thông tin người nhận
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

          <!-- Receiver name -->

          <div>

            <label
              for="customerOrderReceiverName"
              class="block text-[12.5px] font-medium text-ink mb-1.5"
            >
              Họ tên người nhận
              <span class="text-bad">*</span>
            </label>

            <input
              id="customerOrderReceiverName"
              type="text"
              maxlength="120"
              autocomplete="name"
              placeholder="Nguyễn Văn A"
              class="w-full h-10 px-3 rounded-md border border-line text-[13.5px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
            >

          </div>


          <!-- Receiver phone -->

          <div>

            <label
              for="customerOrderPhone"
              class="block text-[12.5px] font-medium text-ink mb-1.5"
            >
              Số điện thoại
              <span class="text-bad">*</span>
            </label>

            <input
              id="customerOrderPhone"
              type="tel"
              maxlength="30"
              autocomplete="tel"
              placeholder="09xxxxxxxx"
              class="w-full h-10 px-3 rounded-md border border-line text-[13.5px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
            >

          </div>


          <!-- Email -->

          <div>

            <label
              for="customerOrderEmail"
              class="block text-[12.5px] font-medium text-ink mb-1.5"
            >
              Email
            </label>

            <input
              id="customerOrderEmail"
              type="email"
              maxlength="190"
              autocomplete="email"
              placeholder="you@example.com"
              class="w-full h-10 px-3 rounded-md border border-line text-[13.5px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
            >

          </div>


          <!-- Shipping address -->

          <div class="md:col-span-2">

            <label
              for="customerOrderAddress"
              class="block text-[12.5px] font-medium text-ink mb-1.5"
            >
              Địa chỉ giao hàng
              <span class="text-bad">*</span>
            </label>

            <textarea
              id="customerOrderAddress"
              rows="2"
              maxlength="500"
              autocomplete="street-address"
              placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành..."
              class="w-full px-3 py-2.5 rounded-md border border-line text-[13.5px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20 resize-none"
            ></textarea>

          </div>


          <!-- Note -->

          <div class="md:col-span-2">

            <label
              for="customerOrderNote"
              class="block text-[12.5px] font-medium text-ink mb-1.5"
            >
              Ghi chú đơn hàng
            </label>

            <textarea
              id="customerOrderNote"
              rows="2"
              maxlength="1000"
              placeholder="Ví dụ: giao giờ hành chính, gọi trước khi giao..."
              class="w-full px-3 py-2.5 rounded-md border border-line text-[13.5px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20 resize-none"
            ></textarea>

          </div>

        </div>

      </div>


      <!-- Payment method -->

      <div>

        <div class="text-[13px] font-semibold text-ink mb-3">
          Phương thức thanh toán
        </div>


        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

          <!-- COD -->

          <label
            class="flex items-start gap-3 p-3.5 rounded-lg border border-line cursor-pointer hover:border-accent transition-colors"
          >

            <input
              id="customerPaymentCod"
              type="radio"
              name="customer_payment_method"
              value="cod"
              checked
              class="mt-1 accent-accent"
            >

            <span>

              <span class="block text-[13.5px] font-semibold text-ink">
                Thanh toán khi nhận hàng
              </span>

              <span class="block text-[12px] text-muted mt-1 leading-5">
                Thanh toán tiền mặt khi nhận được hàng.
              </span>

            </span>

          </label>


          <!-- Online -->

          <label
            class="flex items-start gap-3 p-3.5 rounded-lg border border-line cursor-pointer hover:border-accent transition-colors"
          >

            <input
              id="customerPaymentOnline"
              type="radio"
              name="customer_payment_method"
              value="online"
              class="mt-1 accent-accent"
            >

            <span>

              <span class="block text-[13.5px] font-semibold text-ink">
                Thanh toán online
              </span>

              <span class="block text-[12px] text-muted mt-1 leading-5">
                Nhập thông tin tài khoản ngân hàng để nhận diện tài khoản thanh toán.
              </span>

            </span>

          </label>

        </div>


        <!-- Online payment information -->

        <div
          id="customerOnlinePaymentBox"
          class="hidden mt-4 rounded-lg border border-line bg-bg p-4"
        >

          <div class="mb-3">

            <div class="text-[13px] font-semibold text-ink">
              Thông tin tài khoản ngân hàng
            </div>

            <div class="text-[11.5px] text-muted mt-1 leading-5">
              Chỉ nhập tên ngân hàng, số tài khoản và tên chủ tài khoản.
              Không nhập mật khẩu, PIN, OTP hoặc mã CVV.
            </div>

          </div>


          <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

            <!-- Bank name -->

            <div>

              <label
                for="customerBankName"
                class="block text-[12.5px] font-medium text-ink mb-1.5"
              >
                Tên ngân hàng
                <span class="text-bad">*</span>
              </label>

              <input
                id="customerBankName"
                type="text"
                maxlength="120"
                placeholder="Ví dụ: Vietcombank"
                class="w-full h-10 px-3 rounded-md border border-line text-[13.5px] bg-white outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
              >

            </div>


            <!-- Bank account -->

            <div>

              <label
                for="customerBankAccount"
                class="block text-[12.5px] font-medium text-ink mb-1.5"
              >
                Số tài khoản
                <span class="text-bad">*</span>
              </label>

              <input
                id="customerBankAccount"
                type="text"
                inputmode="numeric"
                maxlength="50"
                autocomplete="off"
                placeholder="Nhập số tài khoản"
                class="w-full h-10 px-3 rounded-md border border-line text-[13.5px] bg-white outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
              >

            </div>


            <!-- Bank holder -->

            <div class="md:col-span-2">

              <label
                for="customerBankHolder"
                class="block text-[12.5px] font-medium text-ink mb-1.5"
              >
                Tên chủ tài khoản
                <span class="text-bad">*</span>
              </label>

              <input
                id="customerBankHolder"
                type="text"
                maxlength="150"
                autocomplete="off"
                placeholder="NGUYEN VAN A"
                class="w-full h-10 px-3 rounded-md border border-line text-[13.5px] bg-white outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
              >

            </div>

          </div>

        </div>

      </div>


      <!-- Notice -->

      <div
        class="rounded-md bg-brand/5 border border-brand/10 p-3 text-[12px] text-muted leading-5"
      >
        Đơn hàng sẽ được tạo ở trạng thái chờ xử lý. Hệ thống chỉ kiểm tra
        tồn kho khi đặt đơn và chưa trừ tồn kho hoặc ghi nhận doanh thu cho
        đến khi đơn được xác nhận thanh toán.
      </div>

    </div>


    <!-- Footer -->

    <div
      class="border-t border-line p-5 shrink-0 flex flex-col-reverse sm:flex-row gap-2 sm:justify-end"
    >

      <button
        type="button"
        id="btnCancelCustomerCheckout"
        class="h-11 px-5 rounded-md border border-line text-[13.5px] font-semibold"
      >
        Hủy
      </button>

      <button
        type="button"
        id="btnConfirmCustomerCheckout"
        class="h-11 px-6 rounded-md bg-accent hover:bg-accent-hover text-white text-[13.5px] font-bold"
      >
        Xác nhận đặt hàng
      </button>

    </div>

  </div>

</div>

<?php else: ?>

<div class="flex flex-wrap items-center justify-between gap-3 mb-5">

  <div class="flex items-center gap-2 flex-1 min-w-[240px] max-w-[420px]">

    <input
      id="searchInput"
      type="text"
      value="<?= e($filters['search']) ?>"
      placeholder="Tìm theo tên, SKU, mã vạch..."
      class="w-full h-10 px-3.5 rounded-md border border-line text-[13.5px] focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none"
    >

    <select
      id="categoryFilter"
      class="h-10 px-2 rounded-md border border-line text-[13.5px] outline-none"
    >

      <option value="">
        Tất cả danh mục
      </option>

      <?php foreach ($categories as $c): ?>

        <option
          value="<?= $c['id'] ?>"
          <?= ($filters['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>
        >
          <?= e($c['name']) ?>
        </option>

      <?php endforeach; ?>

    </select>

  </div>


  <div class="flex items-center gap-2">

    <?php if ($canEdit): ?>

      <button
        type="button"
        id="btnExportExcel"
        class="h-10 px-4 rounded-md border border-line text-[13.5px] font-medium text-ink hover:bg-bg flex items-center gap-1.5"
      >
        Xuất Excel
      </button>

    <?php endif; ?>

  </div>

</div>


<div class="bg-surface rounded-lg border border-line overflow-x-auto">

  <table
    id="productsTable"
    class="display"
    style="width:100%"
  >

    <thead>

      <tr>
        <th>Ảnh</th>
        <th>SKU</th>
        <th>Tên sản phẩm</th>
        <th>Danh mục</th>
        <th>Giá bán</th>
        <th>Tồn kho</th>
        <th>Trạng thái</th>

        <?php if ($canEdit): ?>
          <th>Thao tác</th>
        <?php endif; ?>

      </tr>

    </thead>

  </table>

</div>


<!-- Export Excel modal -->

<div
  id="exportExcelModal"
  class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4"
>

  <div class="bg-white rounded-lg w-full max-w-md p-6">

    <h3 class="font-semibold text-[16px] mb-1">
      Xuất Excel
    </h3>

    <p class="text-[13px] text-muted mb-4">
      Chọn cách lưu file Excel sản phẩm.
    </p>

    <div class="grid gap-2">

      <button
        type="button"
        id="btnExportSaveAs"
        class="w-full min-h-11 rounded-md border border-line px-4 text-left hover:bg-bg"
      >

        <span class="block text-[13.5px] font-semibold text-ink">
          Lưu thành file mới
        </span>

        <span class="block text-[12px] text-muted mt-0.5">
          Chọn tên file và vị trí lưu trên máy tính.
        </span>

      </button>


      <button
        type="button"
        id="btnExportUpdateExisting"
        class="w-full min-h-11 rounded-md border border-line px-4 text-left hover:bg-bg"
      >

        <span class="block text-[13.5px] font-semibold text-ink">
          Cập nhật file Excel đã có
        </span>

        <span class="block text-[12px] text-muted mt-0.5">
          Chọn file .xlsx cũ và ghi đè bằng dữ liệu xuất mới.
        </span>

      </button>

    </div>


    <div class="flex justify-end mt-4">

      <button
        type="button"
        id="btnCloseExportExcel"
        class="h-10 px-4 rounded-md border border-line text-[13.5px]"
      >
        Hủy
      </button>

    </div>

  </div>

</div>

<?php endif; ?>


<script
  type="module"
  src="/assets/js/product.js"
></script>