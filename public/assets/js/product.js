import api from './api.js';
import { toast, DT_VI } from './app.js';

const currentRole =
  window.APP?.user?.role ?? '';

const isCustomer =
  currentRole === ''
  || currentRole === 'customer';

const table =
  document.getElementById('productsTable');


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


// ================= Products list (DataTables) =================


// ================= Customer product browser =================

if (isCustomer) {

  const grid =
    document.getElementById(
      'customerProductGrid'
    );

  const empty =
    document.getElementById(
      'customerProductEmpty'
    );

  const searchInput =
    document.getElementById(
      'customerProductSearch'
    );

  const categoryFilter =
    document.getElementById(
      'customerCategoryFilter'
    );

  const cartBar =
    document.getElementById(
      'customerCartBar'
    );

  const cartSummary =
    document.getElementById(
      'customerCartSummary'
    );

  const cartModal =
    document.getElementById(
      'customerCartModal'
    );

  const cartItems =
    document.getElementById(
      'customerCartItems'
    );

  const cartTotal =
    document.getElementById(
      'customerCartTotal'
    );

  const checkoutModal =
    document.getElementById(
      'customerCheckoutModal'
    );

  const checkoutSummary =
    document.getElementById(
      'customerCheckoutSummary'
    );

  let timer = null;


  /*
   * ==========================================================
   * CART STORAGE
   * ==========================================================
   */

  function getCart() {

    try {

      const cart =
        JSON.parse(
          localStorage.getItem(
            'customer_cart'
          ) || '[]'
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


  /*
   * ==========================================================
   * PRODUCT GRID
   * ==========================================================
   */

  function renderProducts(products) {

    if (!grid) {

      console.error(
        '[CUSTOMER PRODUCTS] customerProductGrid not found'
      );

      return;
    }


    if (!Array.isArray(products)) {
      products = [];
    }


    if (!products.length) {

      grid.innerHTML = '';

      empty?.classList.remove(
        'hidden'
      );

      return;
    }


    empty?.classList.add(
      'hidden'
    );


    grid.innerHTML =
      products.map(
        (product) => {

          const quantity =
            Number(
              product.quantity ?? 0
            );


          const disabled =
            quantity <= 0;


          const productId =
            Number(
              product.id
            );


          const productName =
            product.name || '';


          const productPrice =
            Number(
              product.sell_price || 0
            );


          const productUnit =
            product.unit || 'cái';


          const productImage =
            product.image_url || '';


          const image =
            productImage
              ? `
                <a
                  href="/products/${productId}"
                  class="block"
                  aria-label="Xem chi tiết ${escapeHtml(productName)}"
                >
                  <img
                    src="${escapeHtml(productImage)}"
                    alt="${escapeHtml(productName)}"
                    class="w-full h-48 object-cover hover:opacity-95 transition-opacity"
                  >
                </a>
              `
              : `
                <a
                  href="/products/${productId}"
                  class="block"
                  aria-label="Xem chi tiết ${escapeHtml(productName)}"
                >
                  <div
                    class="w-full h-48 bg-bg flex items-center justify-center text-muted text-3xl hover:bg-[#EEF0F2] transition-colors"
                  >
                    📦
                  </div>
                </a>
              `;


          return `
            <article
              class="bg-surface border border-line rounded-xl overflow-hidden hover:shadow-sm transition-shadow"
            >

              ${image}


              <div class="p-4">

                <div class="text-[11px] text-muted mb-1">
                  ${escapeHtml(
                    product.category_name
                    || 'Sản phẩm'
                  )}
                </div>


                <h3
                  class="font-semibold text-[15px] text-ink line-clamp-2 min-h-[42px]"
                >
                  <a
                    href="/products/${productId}"
                    class="hover:text-accent transition-colors"
                  >
                    ${escapeHtml(
                      productName
                    )}
                  </a>
                </h3>


                <div
                  class="mt-2 text-[17px] font-bold text-accent"
                >
                  ${formatMoney(
                    productPrice
                  )}
                </div>


                <div
                  class="mt-1 text-[12px] ${
                    disabled
                      ? 'text-bad'
                      : 'text-muted'
                  }"
                >
                  ${
                    disabled
                      ? 'Tạm hết hàng'
                      : `Còn ${quantity} ${
                          escapeHtml(
                            productUnit
                          )
                        }`
                  }
                </div>


                <!-- PRODUCT ACTIONS -->

                <div
                  class="grid grid-cols-1 gap-2 mt-4"
                >

                  <a
                    href="/products/${productId}"
                    class="h-9 rounded-md border border-line hover:bg-bg text-ink text-[12.5px] font-semibold inline-flex items-center justify-center"
                  >
                    Xem chi tiết
                  </a>


                  <div
                    class="grid grid-cols-2 gap-2"
                  >

                    <button
                      type="button"
                      data-customer-add-cart
                      data-product-id="${productId}"
                      data-product-name="${escapeHtml(productName)}"
                      data-product-price="${productPrice}"
                      data-product-unit="${escapeHtml(productUnit)}"
                      data-product-image="${escapeHtml(productImage)}"
                      ${disabled ? 'disabled' : ''}
                      class="h-10 rounded-md border ${
                        disabled
                          ? 'border-line text-muted cursor-not-allowed'
                          : 'border-accent text-accent hover:bg-accent/5'
                      } text-[12.5px] font-semibold"
                    >
                      Thêm giỏ
                    </button>


                    <button
                      type="button"
                      data-customer-buy-now
                      data-product-id="${productId}"
                      data-product-name="${escapeHtml(productName)}"
                      data-product-price="${productPrice}"
                      data-product-unit="${escapeHtml(productUnit)}"
                      data-product-image="${escapeHtml(productImage)}"
                      ${disabled ? 'disabled' : ''}
                      class="h-10 rounded-md ${
                        disabled
                          ? 'bg-bg text-muted cursor-not-allowed'
                          : 'bg-accent hover:bg-accent-hover text-white'
                      } text-[12.5px] font-semibold"
                    >
                      ${
                        disabled
                          ? 'Hết hàng'
                          : 'Đặt đơn'
                      }
                    </button>

                  </div>

                </div>

              </div>

            </article>
          `;
        }
      ).join('');
  }


  /*
   * ==========================================================
   * LOAD PRODUCTS
   * ==========================================================
   */

  async function loadCustomerProducts() {

    const search =
      searchInput?.value.trim() || '';


    const category =
      categoryFilter?.value || '';


    const params =
      new URLSearchParams({
        search,
        category_id: category,
        per_page: '1000',
      });


    const url =
      '/api/products?' + params.toString();


    try {

      console.log(
        '[CUSTOMER PRODUCTS] Loading:',
        url
      );


      const result =
        await api.get(url);


      console.log(
        '[CUSTOMER PRODUCTS] API result:',
        result
      );


      let products = [];


      if (Array.isArray(result)) {

        products = result;

      } else if (
        Array.isArray(result?.data)
      ) {

        products = result.data;

      } else if (
        Array.isArray(result?.data?.data)
      ) {

        products = result.data.data;

      }


      console.log(
        '[CUSTOMER PRODUCTS] Found:',
        products.length,
        products
      );


      renderProducts(products);

    } catch (error) {

      console.error(
        '[CUSTOMER PRODUCTS] Load error:',
        error
      );


      renderProducts([]);


      toast(
        'error',
        error?.message
        || 'Không thể tải sản phẩm.'
      );

    }
  }


  /*
   * ==========================================================
   * CART RENDER
   * ==========================================================
   */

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


  function renderCart() {

    const cart =
      getCart();


    const totalQty =
      cart.reduce(
        (sum, item) =>
          sum
          + Number(
            item.quantity || 0
          ),
        0
      );


    const total =
      cartSubtotal();


    if (cartBar) {

      if (cart.length) {

        cartBar.classList.remove(
          'hidden'
        );

      } else {

        cartBar.classList.add(
          'hidden'
        );

      }

    }


    if (cartSummary) {

      cartSummary.textContent =
        `${totalQty} sản phẩm · ${formatMoney(total)}`;

    }


    if (cartTotal) {

      cartTotal.textContent =
        formatMoney(total);

    }


    if (!cartItems) {
      return;
    }


    if (!cart.length) {

      cartItems.innerHTML = `
        <div
          class="py-10 text-center text-muted text-[13.5px]"
        >
          Giỏ hàng đang trống.
        </div>
      `;

      return;
    }


    cartItems.innerHTML =
      cart.map(
        (item, index) => `

          <div
            class="flex gap-3 border-b border-[#EDEFEE] pb-3"
          >

            <div
              class="w-16 h-16 shrink-0 rounded-md bg-bg overflow-hidden"
            >
              ${
                item.image_url
                  ? `
                    <img
                      src="${escapeHtml(item.image_url)}"
                      class="w-full h-full object-cover"
                    >
                  `
                  : `
                    <div
                      class="w-full h-full flex items-center justify-center"
                    >
                      📦
                    </div>
                  `
              }
            </div>


            <div class="flex-1 min-w-0">

              <div
                class="font-medium text-[13.5px] truncate"
              >
                ${escapeHtml(item.name)}
              </div>


              <div
                class="text-[12px] text-muted mt-0.5"
              >
                ${formatMoney(item.price)}
                /
                ${escapeHtml(item.unit || 'cái')}
              </div>


              <div
                class="flex items-center gap-2 mt-2"
              >

                <button
                  type="button"
                  data-cart-minus="${index}"
                  class="w-7 h-7 rounded border border-line"
                >
                  −
                </button>


                <span
                  class="w-8 text-center text-[13px]"
                >
                  ${Number(item.quantity)}
                </span>


                <button
                  type="button"
                  data-cart-plus="${index}"
                  class="w-7 h-7 rounded border border-line"
                >
                  +
                </button>


                <button
                  type="button"
                  data-cart-remove="${index}"
                  class="ml-auto text-bad text-[12.5px]"
                >
                  Xóa
                </button>

              </div>

            </div>


            <div
              class="text-right font-semibold text-[13px] whitespace-nowrap"
            >
              ${formatMoney(
                Number(item.price)
                * Number(item.quantity)
              )}
            </div>

          </div>

        `
      ).join('');

  }


  /*
   * ==========================================================
   * ADD TO CART
   * ==========================================================
   */

  function addToCartFromButton(button) {

    const cart =
      getCart();


    const productId =
      Number(
        button.dataset.productId
      );


    const product = {

      id:
        productId,

      name:
        button.dataset.productName,

      price:
        Number(
          button.dataset.productPrice
          || 0
        ),

      unit:
        button.dataset.productUnit
        || 'cái',

      image_url:
        button.dataset.productImage
        || '',

      quantity:
        1,
    };


    const existing =
      cart.find(
        item =>
          Number(item.id)
          === productId
      );


    if (existing) {

      existing.quantity += 1;

    } else {

      cart.push(product);

    }


    saveCart(cart);

    renderCart();


    toast(
      'success',
      `Đã thêm "${product.name}" vào giỏ hàng.`
    );

  }


  /*
   * ==========================================================
   * BUY NOW
   * ==========================================================
   */

  function buyNowFromButton(button) {

    const productId =
      Number(
        button.dataset.productId
      );


    const product = {

      id:
        productId,

      name:
        button.dataset.productName,

      price:
        Number(
          button.dataset.productPrice
          || 0
        ),

      unit:
        button.dataset.productUnit
        || 'cái',

      image_url:
        button.dataset.productImage
        || '',

      quantity:
        1,
    };


    /*
     * Buy now chỉ lấy sản phẩm này,
     * không gộp với giỏ hiện tại.
     */
    saveCart([product]);

    renderCart();


    /*
     * Guest vẫn có thể bấm "Đặt đơn",
     * nhưng chỉ đưa sản phẩm vào giỏ.
     *
     * Việc checkout sẽ yêu cầu tài khoản
     * ở trang /cart.
     */
    if (currentRole !== 'customer') {

      window.location.href =
        '/cart';

      return;
    }


    openCheckoutModal();

  }


  /*
   * ==========================================================
   * CHECKOUT MODAL
   * ==========================================================
   */

  function openCheckoutModal() {

    const cart =
      getCart();


    if (!cart.length) {

      toast(
        'warning',
        'Giỏ hàng đang trống.'
      );

      return;
    }


    if (checkoutSummary) {

      checkoutSummary.innerHTML =
        cart.map(
          item => `
            <div
              class="flex justify-between gap-3 py-1"
            >

              <span>
                ${escapeHtml(item.name)}
                ×
                ${Number(item.quantity)}
              </span>

              <strong>
                ${formatMoney(
                  Number(item.price)
                  * Number(item.quantity)
                )}
              </strong>

            </div>
          `
        ).join('')
        + `
          <div
            class="border-t border-line mt-2 pt-2 flex justify-between"
          >

            <strong>
              Tổng
            </strong>

            <strong class="text-accent">
              ${formatMoney(
                cartSubtotal()
              )}
            </strong>

          </div>
        `;

    }


    const grandTotal =
      document.getElementById(
        'customerOrderGrandTotal'
      );


    if (grandTotal) {

      grandTotal.textContent =
        formatMoney(
          cartSubtotal()
        );

    }


    const codRadio =
      document.getElementById(
        'customerPaymentCod'
      );


    if (
      codRadio
      && !document.querySelector(
        'input[name="customer_payment_method"]:checked'
      )
    ) {

      codRadio.checked =
        true;

    }


    updateOnlinePaymentVisibility();


    checkoutModal?.classList.remove(
      'hidden'
    );


    checkoutModal?.classList.add(
      'flex'
    );

  }


  function updateOnlinePaymentVisibility() {

    const onlineBox =
      document.getElementById(
        'customerOnlinePaymentBox'
      );


    const onlineRadio =
      document.getElementById(
        'customerPaymentOnline'
      );


    const confirmButton =
      document.getElementById(
        'btnConfirmCustomerCheckout'
      );


    if (!onlineBox || !onlineRadio) {
      return;
    }


    if (onlineRadio.checked) {

      onlineBox.classList.remove(
        'hidden'
      );


      if (confirmButton) {

        confirmButton.textContent =
          'Đặt đơn';

      }

    } else {

      onlineBox.classList.add(
        'hidden'
      );


      if (confirmButton) {

        confirmButton.textContent =
          'Xác nhận đặt hàng';

      }

    }

  }


  function closeCheckoutModal() {

    checkoutModal?.classList.add(
      'hidden'
    );


    checkoutModal?.classList.remove(
      'flex'
    );

  }


  /*
   * ==========================================================
   * CUSTOMER CHECKOUT API
   * ==========================================================
   */

  async function checkoutCustomer() {

    const cart =
      getCart();


    if (!cart.length) {

      toast(
        'warning',
        'Giỏ hàng đang trống.'
      );

      return;
    }


    const receiverName =
      document.getElementById(
        'customerOrderReceiverName'
      )?.value.trim() || '';


    const receiverPhone =
      document.getElementById(
        'customerOrderPhone'
      )?.value.trim() || '';


    const receiverEmail =
      document.getElementById(
        'customerOrderEmail'
      )?.value.trim() || '';


    const shippingAddress =
      document.getElementById(
        'customerOrderAddress'
      )?.value.trim() || '';


    const orderNote =
      document.getElementById(
        'customerOrderNote'
      )?.value.trim() || '';


    const paymentRadio =
      document.querySelector(
        'input[name="customer_payment_method"]:checked'
      );


    const paymentMethod =
      paymentRadio?.value || 'cod';


    const totalAmount =
      cartSubtotal();


    if (!receiverName) {

      toast(
        'warning',
        'Vui lòng nhập tên người nhận.'
      );

      return;
    }


    if (!receiverPhone) {

      toast(
        'warning',
        'Vui lòng nhập số điện thoại người nhận.'
      );

      return;
    }


    if (!shippingAddress) {

      toast(
        'warning',
        'Vui lòng nhập địa chỉ giao hàng.'
      );

      return;
    }


    let bankName = '';
    let bankAccount = '';
    let bankHolder = '';


    if (paymentMethod === 'online') {

      bankName =
        document.getElementById(
          'customerBankName'
        )?.value.trim() || '';


      bankAccount =
        document.getElementById(
          'customerBankAccount'
        )?.value.trim() || '';


      bankHolder =
        document.getElementById(
          'customerBankHolder'
        )?.value.trim() || '';


      if (!bankName) {

        toast(
          'warning',
          'Vui lòng nhập tên ngân hàng.'
        );

        return;
      }


      if (!bankAccount) {

        toast(
          'warning',
          'Vui lòng nhập số tài khoản.'
        );

        return;
      }


      if (!bankHolder) {

        toast(
          'warning',
          'Vui lòng nhập tên chủ tài khoản.'
        );

        return;
      }


      const confirmOnline =
        await Swal.fire({

          icon:
            'info',

          title:
            'Thanh toán online',

          html:
            'Sau khi tạo đơn, hệ thống sẽ hiển thị mã QR để bạn chuyển khoản.<br><br>' +
            '<strong>Lưu ý:</strong> Đơn chỉ được xác nhận đã thanh toán ' +
            'sau khi hệ thống/nhân viên kiểm tra giao dịch.',

          showCancelButton:
            true,

          confirmButtonText:
            'Tiếp tục',

          cancelButtonText:
            'Quay lại',

          focusCancel:
            true,

        });


      if (!confirmOnline.isConfirmed) {
        return;
      }

    }


    const confirmButton =
      document.getElementById(
        'btnConfirmCustomerCheckout'
      );


    if (confirmButton) {

      confirmButton.disabled =
        true;

      confirmButton.textContent =
        paymentMethod === 'online'
          ? 'Đang tạo đơn...'
          : 'Đang xử lý...';

    }


    try {

      const result =
        await api.post(
          '/api/customer/orders',
          {

            items:
              cart.map(
                item => ({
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


      const orderCode =
        String(
          result?.code || ''
        );


      localStorage.removeItem(
        'customer_cart'
      );


      closeCheckoutModal();

      renderCart();


      /*
       * =======================================================
       * COD
       * =======================================================
       */

      if (paymentMethod === 'cod') {

        await Swal.fire({

          icon:
            'success',

          title:
            'Đặt hàng thành công',

          html:
            `Mã đơn: <strong>${escapeHtml(
              orderCode
            )}</strong><br><br>` +

            'Phương thức thanh toán: ' +
            '<strong>COD</strong><br><br>' +

            '<span style="color:#6b7280">' +
            'Đơn đang ở trạng thái chờ xử lý.' +
            '</span>',

          confirmButtonText:
            'Xem đơn hàng',

        });

      }


      /*
       * =======================================================
       * ONLINE PAYMENT
       * =======================================================
       */

      else {

        await Swal.fire({

          icon:
            'info',

          title:
            'Đơn đã tạo - chờ thanh toán',

          width:
            520,

          html:
            `
              <div style="text-align:center">

                <div
                  style="
                    font-size:14px;
                    color:#6b7280;
                    margin-bottom:10px;
                  "
                >
                  Vui lòng quét mã QR để chuyển khoản
                </div>


                <div
                  style="
                    display:flex;
                    justify-content:center;
                    margin-bottom:14px;
                  "
                >

                  <img
                    src="/assets/images/bank-qr.png"
                    alt="Mã QR thanh toán"
                    style="
                      width:260px;
                      height:260px;
                      object-fit:contain;
                      border:1px solid #e5e7eb;
                      border-radius:10px;
                      padding:8px;
                      background:#ffffff;
                    "
                  >

                </div>


                <div
                  style="
                    text-align:left;
                    background:#f8fafc;
                    border-radius:8px;
                    padding:12px 14px;
                    margin-bottom:12px;
                  "
                >

                  <div style="margin-bottom:6px">
                    <strong>Mã đơn:</strong>
                    ${escapeHtml(orderCode)}
                  </div>


                  <div style="margin-bottom:6px">
                    <strong>Số tiền:</strong>
                    ${formatMoney(totalAmount)}
                  </div>


                  <div>
                    <strong>Nội dung chuyển khoản:</strong>
                    ${escapeHtml(orderCode)}
                  </div>

                </div>


                <div
                  style="
                    font-size:13px;
                    line-height:1.6;
                    color:#6b7280;
                    text-align:left;
                  "
                >
                  Sau khi chuyển khoản, vui lòng giữ lại
                  giao dịch để đối chiếu.
                  Đơn hiện tại <strong>chưa được xác nhận
                  đã thanh toán</strong>.
                  Nhân viên sẽ kiểm tra và xác nhận thanh toán
                  trước khi đơn được hoàn tất.
                </div>

              </div>
            `,

          confirmButtonText:
            'Tôi đã chuyển khoản',

          showCancelButton:
            true,

          cancelButtonText:
            'Đóng',

          allowOutsideClick:
            false,

          allowEscapeKey:
            true,

        });

      }


      window.location.href =
        '/orders';


    } catch (error) {

      await Swal.fire({

        icon:
          'error',

        title:
          'Không thể tạo đơn',

        text:
          error?.message
          || 'Không thể tạo đơn hàng.',

      });

    } finally {

      if (confirmButton) {

        confirmButton.disabled =
          false;

        updateOnlinePaymentVisibility();

      }

    }
  }


  /*
   * ==========================================================
   * EVENTS
   * ==========================================================
   */

  searchInput?.addEventListener(
    'input',
    () => {

      clearTimeout(timer);


      timer =
        setTimeout(
          loadCustomerProducts,
          300
        );

    }
  );


  categoryFilter?.addEventListener(
    'change',
    loadCustomerProducts
  );


  grid?.addEventListener(
    'click',
    (event) => {

      const addButton =
        event.target.closest(
          '[data-customer-add-cart]'
        );


      const buyButton =
        event.target.closest(
          '[data-customer-buy-now]'
        );


      if (addButton) {

        addToCartFromButton(
          addButton
        );

        return;
      }


      if (buyButton) {

        buyNowFromButton(
          buyButton
        );

      }

    }
  );


  document
    .getElementById(
      'btnCustomerCart'
    )
    ?.addEventListener(
      'click',
      () => {

        renderCart();


        cartModal
          ?.classList.remove(
            'hidden'
          );


        cartModal
          ?.classList.add(
            'flex'
          );

      }
    );


  document
    .getElementById(
      'btnCloseCustomerCart'
    )
    ?.addEventListener(
      'click',
      () => {

        cartModal
          ?.classList.add(
            'hidden'
          );


        cartModal
          ?.classList.remove(
            'flex'
          );

      }
    );


  document
    .getElementById(
      'btnContinueShopping'
    )
    ?.addEventListener(
      'click',
      () => {

        cartModal
          ?.classList.add(
            'hidden'
          );


        cartModal
          ?.classList.remove(
            'flex'
          );

      }
    );


  cartItems?.addEventListener(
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
          && cart[index].quantity > 1
        ) {

          cart[index].quantity -= 1;

        }


        saveCart(cart);

        renderCart();

        return;
      }


      if (plus) {

        const index =
          Number(
            plus.dataset.cartPlus
          );


        if (cart[index]) {

          cart[index].quantity += 1;

        }


        saveCart(cart);

        renderCart();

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


  document
    .getElementById(
      'btnCustomerCheckout'
    )
    ?.addEventListener(
      'click',
      () => {

        cartModal
          ?.classList.add(
            'hidden'
          );


        cartModal
          ?.classList.remove(
            'flex'
          );


        openCheckoutModal();

      }
    );


  document
    .getElementById(
      'btnCancelCustomerCheckout'
    )
    ?.addEventListener(
      'click',
      closeCheckoutModal
    );


  document
    .getElementById(
      'customerPaymentCod'
    )
    ?.addEventListener(
      'change',
      updateOnlinePaymentVisibility
    );


  document
    .getElementById(
      'customerPaymentOnline'
    )
    ?.addEventListener(
      'change',
      updateOnlinePaymentVisibility
    );


  document
    .getElementById(
      'btnConfirmCustomerCheckout'
    )
    ?.addEventListener(
      'click',
      checkoutCustomer
    );


  /*
   * Initial render.
   */

  renderCart();

  loadCustomerProducts();

}


// ================= Products DataTable =================

if (table) {

  const canEdit =
    !!document.getElementById(
      'btnExportExcel'
    );


  const columns = [

    {
      data: 'image_url',
      orderable: false,

      render: (v) =>
        v

          ? `<img
              src="${escapeHtml(v)}"
              class="w-9 h-9 rounded object-cover border border-line"
            >`

          : `<div
              class="w-9 h-9 rounded bg-bg border border-line"
            ></div>`,
    },


    {
      data: 'sku',

      render: (v) =>
        `<span
          class="tabular text-[12.5px] text-muted"
        >
          ${escapeHtml(v)}
        </span>`,
    },


    {
      data: 'name',

      render: (v, t, row) =>
        `<a
          href="/products/${row.id}/edit"
          class="font-medium text-ink hover:text-accent"
        >
          ${escapeHtml(v)}
        </a>`,
    },


    {
      data: 'category_name',

      render: (v) =>
        v
          ? escapeHtml(v)
          : '<span class="text-muted">—</span>',
    },


    {
      data: 'sell_price',

      render: (v) =>
        `<span class="tabular">
          ${formatMoney(v)}
        </span>`,
    },


    {
      data: 'quantity',

      render: (v, t, row) => {

        const low =
          Number(v)
          <
          Number(row.min_stock);


        return `
          <span
            class="tabular ${
              low
                ? 'text-bad font-semibold'
                : ''
            }"
          >
            ${v ?? 0}
          </span>

          ${
            low
              ? ' <span class="text-[11px] text-bad">Chú ý số lượng hàng </span>'
              : ''
          }
        `;
      },
    },


    {
      data: 'status',

      render: (v) =>
        v === 'active'

          ? `
              <span
                class="inline-flex px-2 py-0.5 rounded-full text-[12px] font-medium bg-ok/10 text-ok"
              >
                Đang bán
              </span>
            `

          : `
              <span
                class="inline-flex px-2 py-0.5 rounded-full text-[12px] font-medium bg-muted/10 text-muted"
              >
                Ngừng bán
              </span>
            `,
    },

  ];


  if (canEdit) {

    columns.push({

      data:
        null,

      orderable:
        false,

      render:
        (v, t, row) => `
          <div class="flex gap-2">

            <a
              href="/products/${row.id}/edit"
              class="text-[12.5px] font-medium text-accent hover:underline"
            >
              Sửa
            </a>


            <button
              data-delete-url="/api/products/${row.id}"
              data-delete-label="sản phẩm &quot;${escapeHtml(row.name)}&quot;"
              class="text-[12.5px] font-medium text-bad hover:underline"
            >
              Xóa
            </button>

          </div>
        `,
    });

  }


  const dt =
    new DataTable(
      table,
      {
        columns,

        language:
          DT_VI,

        pageLength:
          15,

        order:
          [[2, 'asc']],

        layout: {
          topStart:
            null,

          topEnd:
            null,

          bottomStart:
            'info',

          bottomEnd:
            'paging',
        },
      }
    );


  async function loadProducts() {

    const searchInput =
      document.getElementById(
        'searchInput'
      );


    const categoryFilter =
      document.getElementById(
        'categoryFilter'
      );


    const search =
      searchInput?.value.trim()
      || '';


    const category =
      categoryFilter?.value
      || '';


    const params =
      new URLSearchParams({
        search,
        category,
        per_page: '500',
      });


    console.log(
      '[PRODUCTS] Loading:',
      {
        search,
        category,
        url:
          '/api/products?'
          + params.toString(),
      }
    );


    try {

      const result =
        await api.get(
          '/api/products?'
          + params.toString()
        );


      const rows =
        Array.isArray(
          result?.data
        )
          ? result.data
          : [];


      console.log(
        '[PRODUCTS] Found:',
        rows.length,
        rows
      );


      dt.clear();

      dt.rows.add(
        rows
      );

      dt.draw();


    } catch (error) {

      console.error(
        '[PRODUCTS] Không tải được danh sách:',
        error
      );


      toast(
        'error',
        error.message
        || 'Không thể tải danh sách sản phẩm.'
      );


      dt.clear();

      dt.draw();

    }

  }


  let debounce;


  document
    .getElementById(
      'searchInput'
    )
    ?.addEventListener(
      'input',
      () => {

        clearTimeout(
          debounce
        );


        debounce =
          setTimeout(
            () => {

              loadProducts();

            },
            300
          );

      }
    );


  document
    .getElementById(
      'categoryFilter'
    )
    ?.addEventListener(
      'change',
      () => {

        loadProducts();

      }
    );


  // Tải danh sách lần đầu

  loadProducts();


  // ================= Excel export =================

  const exportModal =
    document.getElementById(
      'exportExcelModal'
    );


  const exportButton =
    document.getElementById(
      'btnExportExcel'
    );


  const saveAsButton =
    document.getElementById(
      'btnExportSaveAs'
    );


  const updateExistingButton =
    document.getElementById(
      'btnExportUpdateExisting'
    );


  const closeExportButton =
    document.getElementById(
      'btnCloseExportExcel'
    );


  function openExportModal() {

    exportModal?.classList.remove(
      'hidden'
    );

    exportModal?.classList.add(
      'flex'
    );

  }


  function closeExportModal() {

    exportModal?.classList.add(
      'hidden'
    );

    exportModal?.classList.remove(
      'flex'
    );

  }


  /*
   * Lấy file Excel do backend tạo.
   */

  async function fetchProductExportBlob() {

    const response =
      await fetch(
        '/api/products/export',
        {
          method:
            'GET',

          credentials:
            'same-origin',

          headers: {
            'X-Requested-With':
              'XMLHttpRequest',
          },
        }
      );


    if (!response.ok) {

      let message =
        `Không thể xuất Excel (HTTP ${response.status}).`;


      try {

        const json =
          await response.json();


        if (json?.message) {

          message =
            json.message;

        }

      } catch (_) {

        // Response không phải JSON.

      }


      throw new Error(
        message
      );

    }


    return await response.blob();

  }


  /*
   * Trường hợp 1:
   * Người dùng muốn tạo một file Excel mới.
   */

  async function saveExcelToNewFile() {

    if (
      typeof window.showSaveFilePicker
      !== 'function'
    ) {

      throw new Error(
        'Trình duyệt hiện tại không hỗ trợ chọn trực tiếp vị trí lưu file. ' +
        'Hãy sử dụng Google Chrome hoặc Microsoft Edge.'
      );

    }


    const fileHandle =
      await window.showSaveFilePicker({
        suggestedName:
          'san-pham.xlsx',

        types: [
          {
            description:
              'Excel Workbook',

            accept: {
              'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet': [
                '.xlsx'
              ],
            },
          },
        ],
      });


    const blob =
      await fetchProductExportBlob();


    const writable =
      await fileHandle.createWritable();


    try {

      await writable.write(
        blob
      );

    } finally {

      await writable.close();

    }

  }


  /*
   * Trường hợp 2:
   * Người dùng chọn file Excel cũ.
   */

  async function updateExistingExcelFile() {

    if (
      typeof window.showOpenFilePicker
      !== 'function'
    ) {

      throw new Error(
        'Trình duyệt hiện tại không hỗ trợ chọn và ghi trực tiếp file Excel có sẵn. ' +
        'Hãy sử dụng Google Chrome hoặc Microsoft Edge.'
      );

    }


    const [fileHandle] =
      await window.showOpenFilePicker({
        multiple:
          false,

        types: [
          {
            description:
              'Excel Workbook',

            accept: {
              'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet': [
                '.xlsx'
              ],
            },
          },
        ],
      });


    if (
      !fileHandle.name
        .toLowerCase()
        .endsWith('.xlsx')
    ) {

      throw new Error(
        'Chỉ có thể cập nhật file Excel .xlsx.'
      );

    }


    const permission =
      await fileHandle.requestPermission({
        mode:
          'readwrite',
      });


    if (permission !== 'granted') {

      throw new Error(
        'Bạn chưa cấp quyền ghi vào file Excel đã chọn.'
      );

    }


    const blob =
      await fetchProductExportBlob();


    const writable =
      await fileHandle.createWritable();


    try {

      await writable.write(
        blob
      );

    } finally {

      await writable.close();

    }

  }


  /*
   * Chạy một trong hai kiểu xuất.
   */

  async function runExcelExport(action) {

    closeExportModal();


    try {

      await action();


      toast(
        'success',
        'Đã xuất Excel thành công.'
      );


    } catch (error) {

      if (
        error?.name ===
        'AbortError'
      ) {

        return;

      }


      console.error(
        '[PRODUCT EXPORT] Error:',
        error
      );


      Swal.fire({

        icon:
          'error',

        title:
          'Xuất Excel thất bại',

        text:
          error?.message
          || 'Không thể xuất file Excel.',

      });

    }

  }


  /*
   * Mở modal.
   */

  exportButton?.addEventListener(
    'click',
    openExportModal
  );


  /*
   * Đóng modal.
   */

  closeExportButton?.addEventListener(
    'click',
    closeExportModal
  );


  /*
   * Lưu thành file mới.
   */

  saveAsButton?.addEventListener(
    'click',
    () => {

      runExcelExport(
        saveExcelToNewFile
      );

    }
  );


  /*
   * Ghi đè file Excel có sẵn.
   */

  updateExistingButton?.addEventListener(
    'click',
    () => {

      runExcelExport(
        updateExistingExcelFile
      );

    }
  );

}


// ================= Create/Edit form =================

const form =
  document.getElementById(
    'productForm'
  );


if (form) {

  if (
    window.jQuery
    && typeof jQuery.fn.select2 === 'function'
  ) {

    jQuery('.js-select2').select2({

      width:
        '100%',

      placeholder:
        'Chọn...',

      allowClear:
        true,

    });

  }


  const imageInput =
    document.getElementById(
      'imageInput'
    );


  const imagePreview =
    document.getElementById(
      'imagePreview'
    );


  imageInput?.addEventListener(
    'change',
    () => {

      const file =
        imageInput.files[0];


      if (!file) {
        return;
      }


      imagePreview.src =
        URL.createObjectURL(
          file
        );


      imagePreview.classList.remove(
        'hidden'
      );

    }
  );


  document
    .getElementById(
      'btnGenSku'
    )
    ?.addEventListener(
      'click',
      () => {

        document.getElementById(
          'skuInput'
        ).value =
          'SP-'
          + Math.random()
            .toString(16)
            .slice(2, 8)
            .toUpperCase();

      }
    );


  document
    .getElementById(
      'barcodeInput'
    )
    ?.addEventListener(
      'input',
      (e) => {

        const preview =
          document.getElementById(
            'barcodePreview'
          );


        const val =
          e.target.value.trim();


        if (
          val
          && preview
        ) {

          preview.src =
            '/products/barcode/'
            + encodeURIComponent(
                val
              )
            + '?t='
            + Date.now();

        }

      }
    );


  form.addEventListener(
    'submit',
    async (e) => {

      e.preventDefault();


      const productId =
        form.dataset.productId;


      const formData =
        new FormData(
          form
        );


      const submitBtn =
        form.querySelector(
          'button[type="submit"]'
        );


      submitBtn.disabled =
        true;


      try {

        if (productId) {

          await api.upload(
            '/api/products/'
            + productId,
            formData,
            'PUT'
          );


          toast(
            'success',
            'Đã lưu thay đổi'
          );


        } else {

          await api.upload(
            '/api/products',
            formData
          );


          toast(
            'success',
            'Đã tạo sản phẩm mới'
          );

        }


        setTimeout(
          () => (
            window.location.href =
              '/products'
          ),
          600
        );


      } catch (err) {

        submitBtn.disabled =
          false;


        const fieldErrors =
          err.data
            ? Object.values(
                err.data
              )
              .flat()
              .join('\n')
            : err.message;


        Swal.fire({

          icon:
            'error',

          title:
            'Không thể lưu sản phẩm',

          text:
            fieldErrors,

        });

      }

    }
  );

}