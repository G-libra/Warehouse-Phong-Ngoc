<?php
/** @var string|null $pageTitle */
/** @var string|null $activeMenu */
?>

<div class="space-y-6">

  <!-- ================= HEADER ================= -->

  <section class="bg-brand rounded-2xl overflow-hidden">

    <div class="px-6 py-7 md:px-8 md:py-8">

      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>

          <div class="text-white/60 text-[11px] font-semibold uppercase tracking-[0.16em] mb-2">
            Mua hàng
          </div>

          <h1 class="font-display font-extrabold text-[27px] md:text-[32px] text-white">
            Giỏ hàng
          </h1>

          <p class="text-white/70 text-[13.5px] leading-6 mt-2">
            Kiểm tra sản phẩm, điều chỉnh số lượng và tiến hành đặt hàng.
          </p>

        </div>


        <a
          href="/products"
          class="h-10 px-5 rounded-md border border-white/20 bg-white/10 hover:bg-white/15 text-white text-[13.5px] font-semibold inline-flex items-center justify-center"
        >
          ← Tiếp tục mua hàng
        </a>

      </div>

    </div>

  </section>


  <!-- ================= CART CONTENT ================= -->

  <section class="grid lg:grid-cols-[minmax(0,1fr)_320px] gap-5">

    <!-- Cart items -->

    <div class="bg-surface rounded-xl border border-line overflow-hidden">

      <div class="px-5 py-4 border-b border-line flex items-center justify-between">

        <div>

          <h2 class="font-semibold text-[16px] text-ink">
            Sản phẩm trong giỏ
          </h2>

          <p
            id="cartItemCount"
            class="text-[12px] text-muted mt-1"
          >
            0 sản phẩm
          </p>

        </div>

        <button
          type="button"
          id="btnClearCart"
          class="hidden text-bad text-[12.5px] font-semibold hover:underline"
        >
          Xóa tất cả
        </button>

      </div>


      <div
        id="cartPageItems"
        class="divide-y divide-[#EDEFEE]"
      ></div>


      <!-- Empty state -->

      <div
        id="cartPageEmpty"
        class="hidden px-6 py-14 text-center"
      >

        <div
          class="mx-auto w-14 h-14 rounded-full bg-bg flex items-center justify-center text-2xl"
        >
          🛒
        </div>

        <h3 class="font-semibold text-[16px] text-ink mt-4">
          Giỏ hàng đang trống
        </h3>

        <p class="text-[13px] text-muted mt-1.5">
          Hãy quay lại trang sản phẩm để chọn sản phẩm bạn muốn mua.
        </p>

        <a
          href="/products"
          class="inline-flex items-center justify-center mt-5 h-10 px-5 rounded-md bg-accent hover:bg-accent-hover text-white text-[13.5px] font-semibold"
        >
          Xem sản phẩm
        </a>

      </div>

    </div>


    <!-- Order summary -->

    <aside class="lg:sticky lg:top-5 self-start">

      <div class="bg-surface rounded-xl border border-line overflow-hidden">

        <div class="px-5 py-4 border-b border-line">

          <h2 class="font-semibold text-[16px] text-ink">
            Tóm tắt đơn hàng
          </h2>

        </div>


        <div class="p-5">

          <div class="flex items-center justify-between text-[13.5px]">

            <span class="text-muted">
              Tiền hàng
            </span>

            <strong
              id="cartPageSubtotal"
              class="text-ink"
            >
              0 ₫
            </strong>

          </div>


          <div class="flex items-center justify-between mt-3 text-[13.5px]">

            <span class="text-muted">
              Phí vận chuyển
            </span>

            <span class="text-muted">
              Tính khi xử lý đơn
            </span>

          </div>


          <div class="border-t border-line my-4"></div>


          <div class="flex items-end justify-between gap-3">

            <span class="text-[13.5px] font-medium text-ink">
              Tổng cộng
            </span>

            <strong
              id="cartPageTotal"
              class="text-[21px] text-accent"
            >
              0 ₫
            </strong>

          </div>


          <button
            type="button"
            id="btnCartPageCheckout"
            disabled
            class="mt-5 w-full h-11 rounded-md bg-accent hover:bg-accent-hover disabled:bg-bg disabled:text-muted disabled:cursor-not-allowed text-white text-[13.5px] font-bold transition-colors"
          >
            Tiến hành đặt hàng
          </button>


          <p class="text-[11.5px] text-muted leading-5 mt-3">
            Hệ thống sẽ kiểm tra lại tồn kho trước khi tạo đơn hàng.
          </p>

        </div>

      </div>

    </aside>

  </section>

</div>


<!-- ================= CHECKOUT MODAL ================= -->

<div
  id="cartCheckoutModal"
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
        id="btnCloseCartCheckout"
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
          id="cartCheckoutSummary"
          class="bg-bg rounded-md p-4 text-[13.5px]"
        ></div>

        <div class="flex items-center justify-between mt-3 px-1">

          <span class="text-[13px] text-muted">
            Tổng thanh toán
          </span>

          <strong
            id="cartCheckoutGrandTotal"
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

          <div>

            <label
              for="cartReceiverName"
              class="block text-[12.5px] font-medium text-ink mb-1.5"
            >
              Họ tên người nhận
              <span class="text-bad">*</span>
            </label>

            <input
              id="cartReceiverName"
              type="text"
              maxlength="120"
              autocomplete="name"
              placeholder="Nguyễn Văn A"
              class="w-full h-10 px-3 rounded-md border border-line text-[13.5px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
            >

          </div>


          <div>

            <label
              for="cartReceiverPhone"
              class="block text-[12.5px] font-medium text-ink mb-1.5"
            >
              Số điện thoại
              <span class="text-bad">*</span>
            </label>

            <input
              id="cartReceiverPhone"
              type="tel"
              maxlength="30"
              autocomplete="tel"
              placeholder="09xxxxxxxx"
              class="w-full h-10 px-3 rounded-md border border-line text-[13.5px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
            >

          </div>


          <div>

            <label
              for="cartReceiverEmail"
              class="block text-[12.5px] font-medium text-ink mb-1.5"
            >
              Email
            </label>

            <input
              id="cartReceiverEmail"
              type="email"
              maxlength="190"
              autocomplete="email"
              placeholder="you@example.com"
              class="w-full h-10 px-3 rounded-md border border-line text-[13.5px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
            >

          </div>


          <div class="md:col-span-2">

            <label
              for="cartShippingAddress"
              class="block text-[12.5px] font-medium text-ink mb-1.5"
            >
              Địa chỉ giao hàng
              <span class="text-bad">*</span>
            </label>

            <textarea
              id="cartShippingAddress"
              rows="2"
              maxlength="500"
              autocomplete="street-address"
              placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành..."
              class="w-full px-3 py-2.5 rounded-md border border-line text-[13.5px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20 resize-none"
            ></textarea>

          </div>


          <div class="md:col-span-2">

            <label
              for="cartOrderNote"
              class="block text-[12.5px] font-medium text-ink mb-1.5"
            >
              Ghi chú đơn hàng
            </label>

            <textarea
              id="cartOrderNote"
              rows="2"
              maxlength="1000"
              placeholder="Ví dụ: giao giờ hành chính, gọi trước khi giao..."
              class="w-full px-3 py-2.5 rounded-md border border-line text-[13.5px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20 resize-none"
            ></textarea>

          </div>

        </div>

      </div>


      <!-- Payment -->

      <div>

        <div class="text-[13px] font-semibold text-ink mb-3">
          Phương thức thanh toán
        </div>


        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

          <label
            class="flex items-start gap-3 p-3.5 rounded-lg border border-line cursor-pointer hover:border-accent transition-colors"
          >

            <input
              id="cartPaymentCod"
              type="radio"
              name="cart_payment_method"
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


          <label
            class="flex items-start gap-3 p-3.5 rounded-lg border border-line cursor-pointer hover:border-accent transition-colors"
          >

            <input
              id="cartPaymentOnline"
              type="radio"
              name="cart_payment_method"
              value="online"
              class="mt-1 accent-accent"
            >

            <span>

              <span class="block text-[13.5px] font-semibold text-ink">
                Thanh toán online
              </span>

              <span class="block text-[12px] text-muted mt-1 leading-5">
                Chuyển khoản và chờ nhân viên xác nhận thanh toán.
              </span>

            </span>

          </label>

        </div>


        <!-- Online payment information -->

        <div
          id="cartOnlinePaymentBox"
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

            <div>

              <label
                for="cartBankName"
                class="block text-[12.5px] font-medium text-ink mb-1.5"
              >
                Tên ngân hàng
                <span class="text-bad">*</span>
              </label>

              <input
                id="cartBankName"
                type="text"
                maxlength="120"
                placeholder="Ví dụ: Vietcombank"
                class="w-full h-10 px-3 rounded-md border border-line text-[13.5px] bg-white outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
              >

            </div>


            <div>

              <label
                for="cartBankAccount"
                class="block text-[12.5px] font-medium text-ink mb-1.5"
              >
                Số tài khoản
                <span class="text-bad">*</span>
              </label>

              <input
                id="cartBankAccount"
                type="text"
                inputmode="numeric"
                maxlength="50"
                autocomplete="off"
                placeholder="Nhập số tài khoản"
                class="w-full h-10 px-3 rounded-md border border-line text-[13.5px] bg-white outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
              >

            </div>


            <div class="md:col-span-2">

              <label
                for="cartBankHolder"
                class="block text-[12.5px] font-medium text-ink mb-1.5"
              >
                Tên chủ tài khoản
                <span class="text-bad">*</span>
              </label>

              <input
                id="cartBankHolder"
                type="text"
                maxlength="150"
                autocomplete="off"
                placeholder="NGUYEN VAN A"
                class="w-full h-10 px-3 rounded-md border border-line text-[13.5px] bg-white outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
              >

            </div>

          </div>


          <div class="mt-4 rounded-md bg-white border border-line p-3">

            <div class="text-[12px] text-muted leading-5">
              Sau khi tạo đơn, hệ thống sẽ hiển thị mã đơn và QR thanh toán.
              Nhân viên sẽ xác nhận đơn sau khi kiểm tra giao dịch.
            </div>

          </div>

        </div>

      </div>


      <!-- Notice -->

      <div
        class="rounded-md bg-brand/5 border border-brand/10 p-3 text-[12px] text-muted leading-5"
      >
        Đơn hàng sẽ được tạo ở trạng thái chờ xử lý. Hệ thống kiểm tra
        tồn kho trước khi tạo đơn và chỉ trừ tồn kho khi đơn được xác nhận
        thanh toán.
      </div>

    </div>


    <!-- Footer -->

    <div
      class="border-t border-line p-5 shrink-0 flex flex-col-reverse sm:flex-row gap-2 sm:justify-end"
    >

      <button
        type="button"
        id="btnCancelCartCheckout"
        class="h-11 px-5 rounded-md border border-line text-[13.5px] font-semibold"
      >
        Hủy
      </button>

      <button
        type="button"
        id="btnConfirmCartCheckout"
        class="h-11 px-6 rounded-md bg-accent hover:bg-accent-hover text-white text-[13.5px] font-bold"
      >
        Xác nhận đặt hàng
      </button>

    </div>

  </div>

</div>


<script type="module">
import api from '/assets/js/api.js';

const cartItems = document.getElementById('cartPageItems');
const cartEmpty = document.getElementById('cartPageEmpty');
const cartCount = document.getElementById('cartItemCount');
const cartSubtotalEl = document.getElementById('cartPageSubtotal');
const cartTotalEl = document.getElementById('cartPageTotal');
const clearCartButton = document.getElementById('btnClearCart');
const checkoutButton = document.getElementById('btnCartPageCheckout');

const checkoutModal = document.getElementById('cartCheckoutModal');
const checkoutSummary = document.getElementById('cartCheckoutSummary');
const checkoutGrandTotal = document.getElementById('cartCheckoutGrandTotal');

const closeCheckoutButton =
  document.getElementById('btnCloseCartCheckout');

const cancelCheckoutButton =
  document.getElementById('btnCancelCartCheckout');

const confirmCheckoutButton =
  document.getElementById('btnConfirmCartCheckout');

const paymentCod =
  document.getElementById('cartPaymentCod');

const paymentOnline =
  document.getElementById('cartPaymentOnline');

const onlinePaymentBox =
  document.getElementById('cartOnlinePaymentBox');


function formatMoney(value) {
  return new Intl.NumberFormat('vi-VN').format(
    Number(value || 0)
  ) + ' ₫';
}


function escapeHtml(value) {
  return String(value ?? '').replace(
    /[&<>"']/g,
    (char) => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#39;',
    }[char])
  );
}


function getCart() {
  try {
    const cart = JSON.parse(
      localStorage.getItem('customer_cart') || '[]'
    );

    return Array.isArray(cart)
      ? cart
      : [];
  } catch {
    return [];
  }
}


function saveCart(cart) {
  localStorage.setItem(
    'customer_cart',
    JSON.stringify(cart)
  );
}


function cartSubtotal() {
  return getCart().reduce(
    (sum, item) =>
      sum
      + (
        Number(item.price || 0)
        * Number(item.quantity || 0)
      ),
    0
  );
}


function cartQuantity() {
  return getCart().reduce(
    (sum, item) =>
      sum
      + Number(item.quantity || 0),
    0
  );
}


function renderCart() {
  const cart = getCart();
  const quantity = cartQuantity();
  const total = cartSubtotal();

  cartCount.textContent =
    `${quantity} sản phẩm`;

  cartSubtotalEl.textContent =
    formatMoney(total);

  cartTotalEl.textContent =
    formatMoney(total);

  checkoutButton.disabled =
    cart.length === 0;

  clearCartButton.classList.toggle(
    'hidden',
    cart.length === 0
  );

  if (!cart.length) {

    cartItems.innerHTML = '';

    cartEmpty.classList.remove('hidden');

    return;
  }

  cartEmpty.classList.add('hidden');


  cartItems.innerHTML = cart.map(
    (item, index) => `
      <article class="p-4 md:p-5">

        <div class="flex gap-4">

          <div
            class="w-20 h-20 md:w-24 md:h-24 shrink-0 rounded-lg bg-bg overflow-hidden"
          >
            ${
              item.image_url
                ? `
                  <img
                    src="${escapeHtml(item.image_url)}"
                    alt="${escapeHtml(item.name)}"
                    class="w-full h-full object-cover"
                  >
                `
                : `
                  <div class="w-full h-full flex items-center justify-center text-2xl">
                    📦
                  </div>
                `
            }
          </div>


          <div class="flex-1 min-w-0">

            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-2">

              <div class="min-w-0">

                <h3 class="font-semibold text-[14.5px] text-ink">
                  ${escapeHtml(item.name)}
                </h3>

                <div class="text-[12px] text-muted mt-1">
                  ${formatMoney(item.price)}
                  / ${escapeHtml(item.unit || 'cái')}
                </div>

              </div>


              <strong
                class="text-[15px] text-accent whitespace-nowrap"
              >
                ${formatMoney(
                  Number(item.price || 0)
                  * Number(item.quantity || 0)
                )}
              </strong>

            </div>


            <div class="flex items-center gap-2 mt-4">

              <button
                type="button"
                data-cart-minus="${index}"
                class="w-8 h-8 rounded-md border border-line hover:bg-bg text-[15px]"
                aria-label="Giảm số lượng"
              >
                −
              </button>

              <span
                class="w-9 text-center text-[13.5px] font-semibold"
              >
                ${Number(item.quantity || 0)}
              </span>

              <button
                type="button"
                data-cart-plus="${index}"
                class="w-8 h-8 rounded-md border border-line hover:bg-bg text-[15px]"
                aria-label="Tăng số lượng"
              >
                +
              </button>


              <button
                type="button"
                data-cart-remove="${index}"
                class="ml-3 text-bad text-[12.5px] font-medium hover:underline"
              >
                Xóa
              </button>

            </div>

          </div>

        </div>

      </article>
    `
  ).join('');
}


function renderCheckoutSummary() {
  const cart = getCart();

  checkoutSummary.innerHTML =
    cart.map(
      (item) => `
        <div class="flex items-center justify-between gap-3 py-1.5">
          <span class="text-muted min-w-0">
            ${escapeHtml(item.name)}
            × ${Number(item.quantity || 0)}
          </span>

          <strong class="whitespace-nowrap">
            ${formatMoney(
              Number(item.price || 0)
              * Number(item.quantity || 0)
            )}
          </strong>
        </div>
      `
    ).join('')
    + `
      <div class="border-t border-line mt-2 pt-2 flex items-center justify-between">
        <strong>
          Tổng
        </strong>

        <strong class="text-accent">
          ${formatMoney(cartSubtotal())}
        </strong>
      </div>
    `;

  checkoutGrandTotal.textContent =
    formatMoney(cartSubtotal());
}


function updateOnlinePaymentVisibility() {
  onlinePaymentBox.classList.toggle(
    'hidden',
    !paymentOnline.checked
  );
}


async function requireCustomerAccount() {
  try {
    const result =
      await api.get('/api/auth/me');

    const user =
      result?.user
      ?? result?.data?.user
      ?? result?.data
      ?? result
      ?? null;

    const role =
      user?.role
      ?? null;

    if (role === 'customer') {
      return true;
    }

    await Swal.fire({
      icon: 'info',
      title: 'Cần tài khoản khách hàng',
      text: 'Chức năng đặt hàng chỉ dành cho tài khoản khách hàng. Vui lòng đăng nhập hoặc đăng ký tài khoản khách hàng.',
      confirmButtonText: 'Đã hiểu',
      confirmButtonColor: '#1F4B43',
    });

    return false;

  } catch (error) {

    const result =
      await Swal.fire({
        icon: 'info',
        title: 'Bạn cần đăng ký tài khoản',
        text: 'Bạn vẫn có thể xem sản phẩm và sử dụng giỏ hàng mà không cần tài khoản. Để đặt hàng, vui lòng đăng nhập hoặc đăng ký tài khoản khách hàng.',
        showCancelButton: true,
        confirmButtonText: 'Đăng nhập',
        cancelButtonText: 'Đăng ký',
        confirmButtonColor: '#1F4B43',
        cancelButtonColor: '#6B7280',
        reverseButtons: true,
      });

    if (result.isConfirmed) {
      window.location.href = '/login';
    } else {
      window.location.href = '/register';
    }

    return false;
  }
}


async function openCheckout() {
  const cart = getCart();

  if (!cart.length) {
    return;
  }

  const allowed =
    await requireCustomerAccount();

  if (!allowed) {
    return;
  }

  renderCheckoutSummary();
  updateOnlinePaymentVisibility();

  checkoutModal.classList.remove('hidden');
  checkoutModal.classList.add('flex');
}


function closeCheckout() {
  checkoutModal.classList.add('hidden');
  checkoutModal.classList.remove('flex');
}


async function showOnlinePaymentResult(result) {
  const orderCode =
    result?.code
    || result?.order?.code
    || '';

  const total =
    Number(
      result?.total
      || result?.order?.total
      || cartSubtotal()
      || 0
    );

  await Swal.fire({
    icon: 'info',
    title: 'Chuyển khoản thanh toán',
    html: `
      <div class="text-left">

        <div class="text-[13px] text-muted mb-1">
          Mã đơn
        </div>

        <div class="font-bold text-[16px] mb-4">
          ${escapeHtml(orderCode)}
        </div>


        <div class="text-[13px] text-muted mb-1">
          Số tiền
        </div>

        <div class="font-bold text-[18px] text-accent mb-4">
          ${formatMoney(total)}
        </div>


        <div class="rounded-lg border border-line bg-bg p-3 text-center">

          <img
            src="/assets/images/bank-qr.png"
            alt="QR thanh toán"
            class="w-56 h-56 mx-auto object-contain bg-white rounded-md"
          >

          <div class="text-[12px] text-muted mt-3 leading-5">
            Quét mã QR để chuyển khoản.
            Sau khi chuyển khoản, nhân viên sẽ kiểm tra và xác nhận đơn.
          </div>

        </div>

      </div>
    `,
    confirmButtonText: 'Tôi đã chuyển khoản',
    confirmButtonColor: '#1F4B43',
    allowOutsideClick: false,
  });
}


async function checkoutCustomer() {
  const cart = getCart();

  if (!cart.length) {
    return;
  }


  const receiverName =
    document.getElementById(
      'cartReceiverName'
    )?.value.trim() || '';

  const receiverPhone =
    document.getElementById(
      'cartReceiverPhone'
    )?.value.trim() || '';

  const receiverEmail =
    document.getElementById(
      'cartReceiverEmail'
    )?.value.trim() || '';

  const shippingAddress =
    document.getElementById(
      'cartShippingAddress'
    )?.value.trim() || '';

  const orderNote =
    document.getElementById(
      'cartOrderNote'
    )?.value.trim() || '';

  const paymentMethod =
    document.querySelector(
      'input[name="cart_payment_method"]:checked'
    )?.value || 'cod';


  if (!receiverName) {
    await Swal.fire({
      icon: 'warning',
      title: 'Thiếu thông tin',
      text: 'Vui lòng nhập tên người nhận.',
    });

    return;
  }


  if (!receiverPhone) {
    await Swal.fire({
      icon: 'warning',
      title: 'Thiếu thông tin',
      text: 'Vui lòng nhập số điện thoại người nhận.',
    });

    return;
  }


  if (!shippingAddress) {
    await Swal.fire({
      icon: 'warning',
      title: 'Thiếu thông tin',
      text: 'Vui lòng nhập địa chỉ giao hàng.',
    });

    return;
  }


  let bankName = '';
  let bankAccount = '';
  let bankHolder = '';


  if (paymentMethod === 'online') {

    bankName =
      document.getElementById(
        'cartBankName'
      )?.value.trim() || '';

    bankAccount =
      document.getElementById(
        'cartBankAccount'
      )?.value.trim() || '';

    bankHolder =
      document.getElementById(
        'cartBankHolder'
      )?.value.trim() || '';


    if (!bankName) {
      await Swal.fire({
        icon: 'warning',
        title: 'Thiếu thông tin',
        text: 'Vui lòng nhập tên ngân hàng.',
      });

      return;
    }


    if (!/^[0-9\s]{6,50}$/.test(bankAccount)) {
      await Swal.fire({
        icon: 'warning',
        title: 'Số tài khoản không hợp lệ',
        text: 'Vui lòng kiểm tra lại số tài khoản ngân hàng.',
      });

      return;
    }


    if (
      bankHolder.length < 2
      || bankHolder.length > 150
    ) {
      await Swal.fire({
        icon: 'warning',
        title: 'Tên chủ tài khoản không hợp lệ',
        text: 'Vui lòng kiểm tra lại tên chủ tài khoản.',
      });

      return;
    }
  }


  confirmCheckoutButton.disabled = true;
  confirmCheckoutButton.textContent =
    'Đang xử lý...';


  try {

    const result =
      await api.post(
        '/api/customer/orders',
        {
          items: cart.map(
            (item) => ({
              product_id:
                Number(item.id),

              quantity:
                Number(item.quantity),
            })
          ),

          receiver_name:
            receiverName,

          receiver_phone:
            receiverPhone,

          receiver_email:
            receiverEmail,

          shipping_address:
            shippingAddress,

          note:
            orderNote,

          payment_method:
            paymentMethod,

          bank_name:
            bankName,

          bank_account:
            bankAccount,

          bank_holder:
            bankHolder,
        }
      );


    localStorage.removeItem(
      'customer_cart'
    );


    closeCheckout();

    renderCart();


    if (paymentMethod === 'online') {

      await showOnlinePaymentResult(
        result
      );

    } else {

      const orderCode =
        result?.code
        || result?.order?.code
        || '';

      await Swal.fire({
        icon: 'success',
        title: 'Đặt hàng thành công',
        html: `
          Mã đơn:
          <strong>${escapeHtml(orderCode)}</strong>
          <br><br>
          Đơn hàng đang chờ xử lý.
        `,
        confirmButtonText: 'Xem đơn hàng',
        confirmButtonColor: '#1F4B43',
      });
    }


    window.location.href =
      '/orders';

  } catch (error) {

    await Swal.fire({
      icon: 'error',
      title: 'Không thể tạo đơn',
      text:
        error?.message
        || 'Không thể hoàn tất đơn hàng.',
    });

  } finally {

    confirmCheckoutButton.disabled =
      false;

    confirmCheckoutButton.textContent =
      'Xác nhận đặt hàng';
  }
}


cartItems.addEventListener(
  'click',
  (event) => {

    const minus =
      event.target.closest(
        '[data-cart-minus]'
      );

    const plus =
      event.target.closest(
        '[data-cart-plus]'
      );

    const remove =
      event.target.closest(
        '[data-cart-remove]'
      );


    const cart =
      getCart();


    if (minus) {

      const index =
        Number(
          minus.dataset.cartMinus
        );

      if (
        cart[index]
        && Number(cart[index].quantity) > 1
      ) {
        cart[index].quantity -= 1;
        saveCart(cart);
        renderCart();
      }

      return;
    }


    if (plus) {

      const index =
        Number(
          plus.dataset.cartPlus
        );

      if (cart[index]) {
        cart[index].quantity += 1;
        saveCart(cart);
        renderCart();
      }

      return;
    }


    if (remove) {

      const index =
        Number(
          remove.dataset.cartRemove
        );

      cart.splice(
        index,
        1
      );

      saveCart(cart);
      renderCart();
    }
  }
);


clearCartButton.addEventListener(
  'click',
  async () => {

    const result =
      await Swal.fire({
        icon: 'warning',
        title: 'Xóa toàn bộ giỏ hàng?',
        text: 'Tất cả sản phẩm hiện có trong giỏ sẽ bị xóa.',
        showCancelButton: true,
        confirmButtonText: 'Xóa tất cả',
        cancelButtonText: 'Hủy',
        confirmButtonColor: '#C2571B',
      });

    if (!result.isConfirmed) {
      return;
    }

    localStorage.removeItem(
      'customer_cart'
    );

    renderCart();
  }
);


checkoutButton.addEventListener(
  'click',
  openCheckout
);


closeCheckoutButton.addEventListener(
  'click',
  closeCheckout
);


cancelCheckoutButton.addEventListener(
  'click',
  closeCheckout
);


paymentCod.addEventListener(
  'change',
  updateOnlinePaymentVisibility
);


paymentOnline.addEventListener(
  'change',
  updateOnlinePaymentVisibility
);


confirmCheckoutButton.addEventListener(
  'click',
  checkoutCustomer
);


checkoutModal.addEventListener(
  'click',
  (event) => {

    if (event.target === checkoutModal) {
      closeCheckout();
    }
  }
);


renderCart();

updateOnlinePaymentVisibility();
</script>