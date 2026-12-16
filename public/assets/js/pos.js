import api from './api.js';

function formatMoney(v) {
  return (
    new Intl.NumberFormat('vi-VN')
      .format(Number(v || 0))
    + ' ₫'
  );
}

window.posApp = function () {
  return {
    /*
     * ==========================================================
     * STATE
     * ==========================================================
     */

    products:
      window.POS_DATA?.products || [],

    search: '',

    categoryId: null,

    cart: [],

    discount: 0,

    paymentMethod: 'cash',

    customer: null,

    customerQuery: '',

    customerResults: [],

    showCustomerList: false,

    checking: false,

    /*
     * Transfer payment state
     */
    transferQrOpen: false,

    transferQrUrl:
      '/assets/images/bank-qr.png',

    transferReference: '',

    transferAmount: 0,

    paymentBankName: '',

    paymentAccountNumber: '',

    paymentAccountName: '',


    /*
     * ==========================================================
     * INIT
     * ==========================================================
     */

    init() {
      this.$nextTick(() => {
        this.$refs.scanInput?.focus();
      });

      /*
       * Nút đóng modal chuyển khoản.
       */
      document
        .getElementById('btnCloseTransferQr')
        ?.addEventListener(
          'click',
          () => {
            this.closeTransferPayment();
          }
        );

      /*
       * Nút Hủy.
       */
      document
        .getElementById('btnCancelTransferQr')
        ?.addEventListener(
          'click',
          () => {
            this.closeTransferPayment();
          }
        );

      /*
       * Nút xác nhận đã nhận tiền.
       */
      document
        .getElementById('btnConfirmTransfer')
        ?.addEventListener(
          'click',
          async (event) => {
            event.preventDefault();
            event.stopPropagation();

            console.log(
              '[POS TRANSFER] Confirm clicked'
            );

            await this.confirmTransferPayment();
          }
        );
    },


    /*
     * ==========================================================
     * COMMON
     * ==========================================================
     */

    formatMoney,


    /*
     * ==========================================================
     * PRODUCTS
     * ==========================================================
     */

    async loadProducts() {
      const params =
        new URLSearchParams();

      if (this.search.trim()) {
        params.set(
          'search',
          this.search.trim()
        );
      }

      if (this.categoryId) {
        params.set(
          'category_id',
          this.categoryId
        );
      }

      try {
        this.products =
          await api.get(
            '/api/pos/products?'
            + params.toString()
          );

      } catch (e) {
        console.error(
          '[POS] Load products error:',
          e
        );
      }
    },


    setCategory(id) {
      this.categoryId = id;

      this.loadProducts();
    },


    /*
     * Barcode scanner
     */
    async onScanEnter() {
      const term =
        this.search.trim();

      if (!term) {
        return;
      }

      try {
        const product =
          await api.get(
            '/api/products/lookup?barcode='
            + encodeURIComponent(term)
          );

        this.addToCart(product);

        this.search = '';

        this.products =
          window.POS_DATA?.products
          || this.products;

        await this.loadProducts();

      } catch {
        /*
         * Không phải barcode chính xác.
         * Giữ nguyên search.
         */
      }
    },


    /*
     * ==========================================================
     * CART
     * ==========================================================
     */

    addToCart(p) {
      if (!p || p.quantity <= 0) {
        return;
      }

      const existing =
        this.cart.find(
          (i) =>
            i.product_id === p.id
        );

      if (existing) {

        if (
          existing.quantity <
          p.quantity
        ) {
          existing.quantity += 1;
        }

        return;
      }

      this.cart.push({
        product_id:
          p.id,

        name:
          p.name,

        unit:
          p.unit,

        unit_price:
          Number(p.sell_price),

        quantity:
          1,

        max:
          Number(p.quantity),
      });
    },


    changeQty(idx, delta) {
      const item =
        this.cart[idx];

      if (!item) {
        return;
      }

      item.quantity =
        Math.max(
          1,
          item.quantity + delta
        );

      this.clampQty(idx);
    },


    clampQty(idx) {
      const item =
        this.cart[idx];

      if (!item) {
        return;
      }

      if (item.quantity < 1) {
        item.quantity = 1;
      }

      if (
        item.max > 0
        && item.quantity > item.max
      ) {
        item.quantity =
          item.max;
      }
    },


    subtotal() {
      return this.cart.reduce(
        (sum, item) =>
          sum
          + (
            Number(item.quantity)
            * Number(item.unit_price)
          ),
        0
      );
    },


    total() {
      return Math.max(
        0,
        this.subtotal()
        - (
          Number(this.discount)
          || 0
        )
      );
    },


    clearCart() {
      if (!this.cart.length) {
        return;
      }

      this.cart = [];

      this.discount = 0;

      this.customer = null;

      this.customerQuery = '';

      this.transferQrOpen =
        false;

      this.transferReference =
        '';

      this.transferAmount =
        0;

      const modal =
        document.getElementById(
          'transferQrModal'
        );

      if (modal) {
        modal.classList.add(
          'hidden'
        );

        modal.classList.remove(
          'flex'
        );
      }
    },


    /*
     * ==========================================================
     * CUSTOMER
     * ==========================================================
     */

    async searchCustomers() {
      const query =
        this.customerQuery.trim();

      if (query.length < 2) {
        this.customerResults =
          [];

        return;
      }

      try {
        this.customerResults =
          await api.get(
            '/api/pos/customers?search='
            + encodeURIComponent(query)
          );

      } catch (e) {
        console.error(
          '[POS] Customer search error:',
          e
        );

        this.customerResults =
          [];
      }
    },


    selectCustomer(c) {
      this.customer = c;

      this.customerQuery =
        c.name;

      this.showCustomerList =
        false;
    },


    /*
     * ==========================================================
     * CHECKOUT
     * ==========================================================
     */

    async checkout() {
      console.log(
        '[POS] checkout()',
        {
          cartLength:
            this.cart.length,

          checking:
            this.checking,

          paymentMethod:
            this.paymentMethod,
        }
      );

      if (
        !this.cart.length
        || this.checking
      ) {
        return;
      }

      /*
       * Chuyển khoản:
       * mở QR trước, chưa tạo đơn.
       */
      if (
        this.paymentMethod ===
        'transfer'
      ) {
        this.openTransferPayment();

        return;
      }

      /*
       * Cash / card:
       * checkout bình thường.
       */
      await this.completeCheckout(
        this.paymentMethod
      );
    },


    /*
     * ==========================================================
     * TRANSFER PAYMENT
     * ==========================================================
     */

    openTransferPayment() {
      console.log(
        '[POS TRANSFER] Opening payment'
      );

      const amount =
        Math.round(
          Number(
            this.total()
          ) || 0
        );

      if (amount <= 0) {
        Swal.fire({
          icon: 'warning',

          title:
            'Số tiền không hợp lệ',

          text:
            'Tổng tiền thanh toán phải lớn hơn 0.'
        });

        return;
      }

      const config =
        window.POS_PAYMENT
        || {};

      /*
       * Tiền tố nội dung chuyển khoản.
       */
      const notePrefix =
        String(
          config.notePrefix
          || 'THANHTOAN'
        )
          .trim()
          .replace(
            /\s+/g,
            ''
          );

      /*
       * Tạo mã tham chiếu.
       */
      const now =
        new Date();

      const datePart = [
        String(
          now.getFullYear()
        ).slice(-2),

        String(
          now.getMonth() + 1
        ).padStart(2, '0'),

        String(
          now.getDate()
        ).padStart(2, '0'),
      ].join('');

      const randomPart =
        Math.floor(
          1000
          + Math.random() * 9000
        );

      const reference =
        `${notePrefix}-${datePart}-${randomPart}`;

      /*
       * Lưu state.
       */
      this.transferAmount =
        amount;

      this.transferReference =
        reference;

      this.transferQrUrl =
        '/assets/images/bank-qr.png';

      this.paymentBankName =
        String(
          config.bankName
          || ''
        );

      this.paymentAccountNumber =
        String(
          config.accountNumber
          || ''
        );

      this.paymentAccountName =
        String(
          config.accountName
          || ''
        );

      /*
       * Cập nhật nội dung modal.
       */
      const bankNameEl =
        document.getElementById(
          'transferBankName'
        );

      const accountNumberEl =
        document.getElementById(
          'transferAccountNumber'
        );

      const accountNameEl =
        document.getElementById(
          'transferAccountName'
        );

      const amountEl =
        document.getElementById(
          'transferAmount'
        );

      const referenceEl =
        document.getElementById(
          'transferReference'
        );

      if (bankNameEl) {
        bankNameEl.textContent =
          this.paymentBankName
          || '—';
      }

      if (accountNumberEl) {
        accountNumberEl.textContent =
          this.paymentAccountNumber
          || '—';
      }

      if (accountNameEl) {
        accountNameEl.textContent =
          this.paymentAccountName
          || '—';
      }

      if (amountEl) {
        amountEl.textContent =
          this.formatMoney(
            amount
          );
      }

      if (referenceEl) {
        referenceEl.textContent =
          reference;
      }

      /*
       * Mở modal trực tiếp bằng DOM.
       * Không phụ thuộc x-show của Alpine.
       */
      const modal =
        document.getElementById(
          'transferQrModal'
        );

      if (!modal) {
        console.error(
          '[POS TRANSFER] transferQrModal not found'
        );

        Swal.fire({
          icon: 'error',

          title:
            'Không tìm thấy cửa sổ thanh toán',

          text:
            'Kiểm tra lại src/Views/pos/index.php.'
        });

        return;
      }

      modal.classList.remove(
        'hidden'
      );

      modal.classList.add(
        'flex'
      );

      this.transferQrOpen =
        true;

      console.log(
        '[POS TRANSFER] Modal opened'
      );
    },


    closeTransferPayment() {
      if (this.checking) {
        return;
      }

      const modal =
        document.getElementById(
          'transferQrModal'
        );

      if (modal) {
        modal.classList.add(
          'hidden'
        );

        modal.classList.remove(
          'flex'
        );
      }

      this.transferQrOpen =
        false;

      this.transferQrUrl =
        '';

      this.transferReference =
        '';

      this.transferAmount =
        0;
    },


    /*
     * ==========================================================
     * CONFIRM TRANSFER
     * ==========================================================
     */

    async confirmTransferPayment() {
      console.log(
        '[POS TRANSFER] confirmTransferPayment()',
        {
          cartLength: this.cart.length,
          checking: this.checking,
          paymentMethod: this.paymentMethod,
        }
      );

      if (
        !this.cart.length
        || this.checking
        || this.paymentMethod !== 'transfer'
      ) {
        console.warn(
          '[POS TRANSFER] Cannot confirm'
        );

        return;
      }

      /*
      * SweetAlert2 có thể không tồn tại trong scope của ES module.
      * Ưu tiên window.Swal.
      */
      let confirmed = false;

      if (window.Swal) {
        const result =
          await window.Swal.fire({
            icon: 'question',

            title:
              'Xác nhận đã nhận tiền?',

            text:
              'Chỉ tiếp tục khi bạn đã kiểm tra tài khoản ngân hàng và xác nhận khách đã chuyển đủ tiền.',

            showCancelButton: true,

            confirmButtonText:
              'Đã nhận tiền',

            cancelButtonText:
              'Quay lại',

            focusCancel: true,
          });

        confirmed =
          result.isConfirmed === true;

      } else {
        /*
        * Fallback nếu SweetAlert2 chưa được load.
        */
        confirmed = window.confirm(
          'Xác nhận khách đã chuyển đủ tiền vào tài khoản ngân hàng?'
        );
      }

      console.log(
        '[POS TRANSFER] Confirmation:',
        confirmed
      );

      if (!confirmed) {
        return;
      }

      await this.completeCheckout(
        'transfer'
      );
    },


    /*
     * ==========================================================
     * COMPLETE CHECKOUT
     * ==========================================================
     */

    async completeCheckout(
      paymentMethod
    ) {
      if (
        !this.cart.length
        || this.checking
      ) {
        return;
      }

      this.checking =
        true;

      console.log(
        '[POS] Completing checkout',
        {
          paymentMethod,

          total:
            this.total(),

          cart:
            this.cart,
        }
      );

      try {
        const order =
          await api.post(
            '/api/orders',
            {
              customer_id:
                this.customer?.id
                || null,

              discount:
                Number(
                  this.discount
                )
                || 0,

              payment_method:
                paymentMethod,

              items:
                this.cart.map(
                  (item) => ({
                    product_id:
                      item.product_id,

                    quantity:
                      item.quantity,

                    unit_price:
                      item.unit_price,
                  })
                ),
            }
          );

        console.log(
          '[POS] Order created:',
          order
        );

        /*
         * Đóng modal.
         */
        this.closeTransferPayment();

        /*
         * In hóa đơn.
         */
        try {
          this.printInvoice(
            order
          );
        } catch (printError) {
          console.error(
            '[POS] Print invoice error:',
            printError
          );
        }

        /*
         * Thông báo thành công.
         */
        if (window.Swal) {
          await window.Swal.fire({
            icon: 'success',
            title: 'Thanh toán thành công',
            text: `Đơn ${order.code}`,
            timer: 1800,
            showConfirmButton: false,
          });
        }

        /*
         * Reset POS.
         */
        this.cart = [];

        this.discount =
          0;

        this.customer =
          null;

        this.customerQuery =
          '';

        this.transferReference =
          '';

        this.transferAmount =
          0;

        /*
         * Reload products.
         */
        try {
          await this.loadProducts();

        } catch (loadError) {
          console.error(
            '[POS] Reload products error:',
            loadError
          );
        }

      } catch (e) {

        console.error(
          '[POS] Checkout API error:',
          e
        );

        if (window.Swal) {
          await window.Swal.fire({
            icon: 'error',
            title: 'Không thể hoàn tất thanh toán',
            text:
              e?.message
              || 'Không thể tạo đơn hàng.',
          });
        } else {
          window.alert(
            e?.message
            || 'Không thể tạo đơn hàng.'
          );
        }

      } finally {

        this.checking =
          false;

        this.$nextTick(() => {
          this.$refs.scanInput?.focus();
        });
      }
    },


    /*
     * ==========================================================
     * PRINT INVOICE
     * ==========================================================
     */

    printInvoice(order) {
      const el =
        document.getElementById(
          'lastInvoice'
        );

      if (!el) {
        console.error(
          '[POS] #lastInvoice not found'
        );

        return;
      }

      const lines =
        (order.items || [])
          .map(
            (item) => `
              <div
                style="
                  display:flex;
                  justify-content:space-between;
                "
              >
                <span>
                  ${item.product_name}
                  x${item.quantity}
                </span>

                <span>
                  ${formatMoney(
                    item.subtotal
                  )}
                </span>
              </div>
            `
          )
          .join('');

      el.innerHTML = `
        <div
          style="
            text-align:center;
            margin-bottom:8px;
          "
        >
          <strong
            style="font-size:14px"
          >
            Công Ty TNHH Phong Ngọc
          </strong>

          <br>

          168 Lý Thường Kiệt,
          Q.10, TP.HCM

          <br>

          ĐT: 0281122334
        </div>

        <div
          style="
            border-top:1px dashed #000;
            border-bottom:1px dashed #000;
            padding:4px 0;
            margin-bottom:6px;
          "
        >
          Đơn:
          ${order.code}

          <br>

          Ngày:
          ${
            new Date(
              order.created_at
            ).toLocaleString('vi-VN')
          }

          <br>

          Thanh toán:
          ${
            order.payment_method ===
            'transfer'
              ? 'Chuyển khoản'
              : order.payment_method ===
                'card'
                ? 'Thẻ'
                : 'Tiền mặt'
          }
        </div>

        ${lines}

        <div
          style="
            border-top:1px dashed #000;
            margin-top:6px;
            padding-top:6px;
            display:flex;
            justify-content:space-between;
            font-weight:bold;
          "
        >
          <span>
            Tổng cộng
          </span>

          <span>
            ${formatMoney(
              order.total
            )}
          </span>
        </div>

        <div
          style="
            text-align:center;
            margin-top:10px;
          "
        >
          Cảm ơn quý khách đã mua hàng!
        </div>
      `;

      const onAfterPrint =
        () => {
          el.classList.add(
            'hidden'
          );

          window.removeEventListener(
            'afterprint',
            onAfterPrint
          );
        };

      window.addEventListener(
        'afterprint',
        onAfterPrint
      );

      el.classList.remove(
        'hidden'
      );

      setTimeout(
        () => window.print(),
        150
      );
    },


    /*
     * ==========================================================
     * KEYBOARD
     * ==========================================================
     */

    handleKey(e) {
      if (e.key === 'F2') {
        e.preventDefault();

        this.checkout();

      } else if (
        e.key === 'F4'
      ) {
        e.preventDefault();

        this.clearCart();

      } else if (
        e.key === 'Escape'
      ) {
        this.search = '';

        this.showCustomerList =
          false;
      }
    },
  };
};