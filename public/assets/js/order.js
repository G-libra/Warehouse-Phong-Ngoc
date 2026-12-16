import api from './api.js';
import { toast, DT_VI, confirmAction } from './app.js';

function formatMoney(v) {
  return new Intl.NumberFormat('vi-VN').format(
    Number(v || 0)
  ) + ' ₫';
}

function escapeHtml(value) {
  return String(value ?? '')
    .replace(/[&<>"']/g, (char) => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#39;',
    }[char]));
}

const currentRole =
  window.APP?.user?.role || '';

const canConfirmPayment =
  ['admin', 'manager', 'cashier']
    .includes(currentRole);

const canCancel =
  ['admin', 'manager', 'cashier']
    .includes(currentRole);

const canRefund =
  ['admin', 'manager']
    .includes(currentRole);


// ================= Orders list =================

const table =
  document.getElementById('ordersTable');

if (table) {

  let orders = [];

  const dt =
    new DataTable(
      table,
      {
        language: DT_VI,

        pageLength: 15,

        lengthChange: false,

        order: [[1, 'desc']],

        columns: [

          {
            data: 'code',

            render: (v, t, row) =>
              `<a
                href="/orders/${row.id}"
                class="text-accent font-medium hover:underline"
              >${escapeHtml(v)}</a>`,
          },


          {
            data: 'created_at',

            render: (v) =>
              v
                ? new Date(v)
                    .toLocaleString('vi-VN')
                : '—',
          },


          {
            data: 'customer_name',

            render: (v) =>
              escapeHtml(
                v || 'Khách hàng'
              ),
          },


          {
            data: 'user_name',

            render: (v) =>
              escapeHtml(
                v || '—'
              ),
          },


          {
            data: 'status',

            render: statusBadge,
          },


          {
            data: 'total',

            render: (v) =>
              `<span class="tabular">${formatMoney(v)}</span>`,
          },


          {
            data: null,

            orderable: false,

            searchable: false,

            render: (r) => {

              const btns = [
                `<a
                  href="/orders/${r.id}"
                  class="text-[12.5px] font-medium text-ink hover:underline"
                >Xem</a>`
              ];


              /*
               * Xác nhận thanh toán.
               */
              if (
                r.status === 'pending'
                && canConfirmPayment
              ) {

                btns.push(
                  `<button
                    type="button"
                    data-confirm-id="${r.id}"
                    class="text-[12.5px] font-medium text-ok hover:underline"
                  >Xác nhận</button>`
                );
              }


              /*
               * Hủy đơn.
               */
              if (
                r.status === 'pending'
                && canCancel
              ) {

                btns.push(
                  `<button
                    type="button"
                    data-cancel-id="${r.id}"
                    class="text-[12.5px] font-medium text-bad hover:underline"
                  >Hủy</button>`
                );
              }


              /*
               * Hoàn trả.
               */
              if (
                r.status === 'paid'
                && canRefund
              ) {

                btns.push(
                  `<button
                    type="button"
                    data-refund-id="${r.id}"
                    class="text-[12.5px] font-medium text-warn hover:underline"
                  >Hoàn trả</button>`
                );
              }


              return `
                <div class="flex gap-3 flex-wrap">
                  ${btns.join('')}
                </div>
              `;
            },
          },
        ],
      }
    );


  /*
   * ==========================================================
   * Load orders
   * ==========================================================
   */

  async function loadOrders() {

    const from =
      document.getElementById(
        'filterFrom'
      )?.value || '';

    const to =
      document.getElementById(
        'filterTo'
      )?.value || '';

    const status =
      document.getElementById(
        'filterStatus'
      )?.value || '';


    const params =
      new URLSearchParams({
        from,
        to,
        status,
        per_page: '500',
      });


    try {

      console.log(
        '[ORDERS] Loading with filters:',
        {
          from,
          to,
          status,
        }
      );


      const result =
        await api.get(
          '/api/orders?'
          + params.toString()
        );


      orders =
        Array.isArray(result?.data)
          ? result.data
          : [];


      console.log(
        '[ORDERS] Found:',
        orders.length
      );


      dt.clear();

      dt.rows.add(
        orders
      );

      dt.draw();

    } catch (error) {

      console.error(
        '[ORDERS] Load error:',
        error
      );

      orders = [];

      dt.clear();

      dt.draw();


      Swal.fire({
        icon: 'error',

        title:
          'Không thể tải đơn hàng',

        text:
          error?.message
          || 'Không thể tải danh sách đơn hàng.'
      });
    }
  }


  /*
   * ==========================================================
   * Bộ lọc
   * ==========================================================
   */

  document
    .getElementById(
      'btnFilterOrders'
    )
    ?.addEventListener(
      'click',
      async () => {
        await loadOrders();
      }
    );


  [
    'filterFrom',
    'filterTo',
    'filterStatus',
  ].forEach(
    (id) => {

      document
        .getElementById(id)
        ?.addEventListener(
          'keydown',
          async (event) => {

            if (
              event.key === 'Enter'
            ) {

              event.preventDefault();

              await loadOrders();
            }
          }
        );
    }
  );


  /*
   * ==========================================================
   * Confirm / Cancel / Refund
   * ==========================================================
   */

  table.addEventListener(
    'click',
    async (e) => {

      const confirmBtn =
        e.target.closest(
          '[data-confirm-id]'
        );

      const cancelBtn =
        e.target.closest(
          '[data-cancel-id]'
        );

      const refundBtn =
        e.target.closest(
          '[data-refund-id]'
        );


      /*
       * -------------------------
       * Xác nhận thanh toán
       * -------------------------
       */
      if (confirmBtn) {

        const orderId =
          confirmBtn.dataset.confirmId;


        const order =
          orders.find(
            item =>
              String(item.id)
              === String(orderId)
          );


        const paymentText =
          order?.payment_method
          === 'transfer'
            ? 'chuyển khoản online'
            : 'tiền mặt / COD';


        const ok =
          await confirmAction(
            'Xác nhận thanh toán?',
            `Xác nhận đã nhận đủ tiền cho đơn hàng bằng ${paymentText}. Sau khi xác nhận, đơn sẽ chuyển sang "Đã thanh toán" và hệ thống sẽ trừ tồn kho.`,
            'Xác nhận thanh toán'
          );


        if (!ok) {
          return;
        }


        confirmBtn.disabled =
          true;


        try {

          await api.post(
            `/api/orders/${orderId}/confirm`
          );


          toast(
            'success',
            'Đã xác nhận thanh toán và hoàn thành đơn hàng'
          );


          await loadOrders();

        } catch (err) {

          Swal.fire({
            icon: 'error',

            title:
              'Không thể xác nhận thanh toán',

            text:
              err?.message
              || 'Không thể xác nhận đơn hàng.'
          });


          confirmBtn.disabled =
            false;
        }


        return;
      }


      /*
       * -------------------------
       * Hủy đơn
       * -------------------------
       */
      if (cancelBtn) {

        const ok =
          await confirmAction(
            'Hủy đơn hàng?',
            'Đơn hàng đang chờ xử lý sẽ được hủy.',
            'Hủy đơn'
          );


        if (!ok) {
          return;
        }


        try {

          await api.post(
            `/api/orders/${cancelBtn.dataset.cancelId}/cancel`
          );


          toast(
            'success',
            'Đã hủy đơn hàng'
          );


          await loadOrders();

        } catch (err) {

          Swal.fire({
            icon: 'error',

            title:
              'Không thể hủy',

            text:
              err?.message
              || 'Không thể hủy đơn hàng.'
          });
        }


        return;
      }


      /*
       * -------------------------
       * Hoàn trả
       * -------------------------
       */
      if (refundBtn) {

        const ok =
          await confirmAction(
            'Hoàn trả đơn hàng?',
            'Toàn bộ sản phẩm trong đơn sẽ được nhập lại kho.',
            'Hoàn trả'
          );


        if (!ok) {
          return;
        }


        try {

          await api.post(
            `/api/orders/${refundBtn.dataset.refundId}/refund`
          );


          toast(
            'success',
            'Đã hoàn trả đơn hàng'
          );


          await loadOrders();

        } catch (err) {

          Swal.fire({
            icon: 'error',

            title:
              'Không thể hoàn trả',

            text:
              err?.message
              || 'Không thể hoàn trả đơn hàng.'
          });
        }
      }
    }
  );


  /*
   * Load lần đầu.
   */
  loadOrders();
}


function statusBadge(v) {

  const map = {

    pending: [
      'Chờ xử lý',
      'bg-warn/10 text-warn'
    ],

    paid: [
      'Đã thanh toán',
      'bg-ok/10 text-ok'
    ],

    cancelled: [
      'Đã hủy',
      'bg-muted/10 text-muted'
    ],

    refunded: [
      'Đã hoàn trả',
      'bg-bad/10 text-bad'
    ],
  };


  const [label, cls] =
    map[v]
    || [
      v || '—',
      'bg-muted/10 text-muted'
    ];


  return `
    <span
      class="inline-flex px-2 py-0.5 rounded-full text-[12px] font-medium ${cls}"
    >
      ${escapeHtmlGlobal(label)}
    </span>
  `;
}


/*
 * Escape HTML dùng chung cho các hàm
 * nằm ngoài block Orders list.
 */
function escapeHtmlGlobal(value) {

  return String(value ?? '')
    .replace(/[&<>"']/g, (char) => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#39;',
    }[char]));
}


// ================= Order detail =================

const detailCancelBtn =
  document.getElementById(
    'btnCancelOrder'
  );


const detailRefundBtn =
  document.getElementById(
    'btnRefundOrder'
  );


/*
 * ==========================================================
 * Detail - Confirm payment button
 * ==========================================================
 *
 * Trang detail hiện tại chưa có sẵn nút xác nhận.
 * Chúng ta tạo nút bằng JavaScript khi:
 *
 * - người dùng là admin / manager / cashier
 * - đơn đang pending
 *
 * Nút được đặt ngay phía trên nút Hủy.
 */

let detailConfirmBtn = null;


if (
  detailCancelBtn
  && canConfirmPayment
) {

  detailConfirmBtn =
    document.createElement(
      'button'
    );


  detailConfirmBtn.type =
    'button';


  detailConfirmBtn.id =
    'btnConfirmPayment';


  detailConfirmBtn.dataset.orderId =
    detailCancelBtn.dataset.orderId;


  detailConfirmBtn.className =
    'w-full h-10 rounded-md bg-ok/10 text-ok text-[13.5px] font-semibold hover:bg-ok/20';


  detailConfirmBtn.textContent =
    'Xác nhận đã thanh toán';


  detailCancelBtn.parentNode.insertBefore(
    detailConfirmBtn,
    detailCancelBtn
  );
}


/*
 * Detail - Confirm payment
 */
detailConfirmBtn?.addEventListener(
  'click',
  async () => {

    const orderId =
      detailConfirmBtn.dataset.orderId;


    const ok =
      await confirmAction(
        'Xác nhận thanh toán?',
        'Xác nhận đã nhận đủ tiền cho đơn hàng. Sau khi xác nhận, đơn sẽ chuyển sang "Đã thanh toán" và hệ thống sẽ trừ tồn kho.',
        'Xác nhận thanh toán'
      );


    if (!ok) {
      return;
    }


    detailConfirmBtn.disabled =
      true;


    detailConfirmBtn.textContent =
      'Đang xác nhận...';


    try {

      await api.post(
        `/api/orders/${orderId}/confirm`
      );


      toast(
        'success',
        'Đã xác nhận thanh toán và hoàn thành đơn hàng'
      );


      setTimeout(
        () => window.location.reload(),
        600
      );

    } catch (err) {

      Swal.fire({
        icon: 'error',

        title:
          'Không thể xác nhận thanh toán',

        text:
          err?.message
          || 'Không thể xác nhận đơn hàng.'
      });


      detailConfirmBtn.disabled =
        false;


      detailConfirmBtn.textContent =
        'Xác nhận đã thanh toán';
    }
  }
);


// ================= Order detail - Cancel =================

detailCancelBtn?.addEventListener(
  'click',
  async () => {

    const ok =
      await confirmAction(
        'Hủy đơn hàng?',
        'Đơn hàng đang chờ xử lý sẽ được hủy.',
        'Hủy đơn'
      );


    if (!ok) {
      return;
    }


    try {

      await api.post(
        `/api/orders/${detailCancelBtn.dataset.orderId}/cancel`
      );


      toast(
        'success',
        'Đã hủy đơn hàng'
      );


      setTimeout(
        () => window.location.reload(),
        600
      );

    } catch (err) {

      Swal.fire({
        icon: 'error',

        title:
          'Không thể hủy',

        text:
          err?.message
          || 'Không thể hủy đơn hàng.'
      });
    }
  }
);


// ================= Order detail - Refund =================

detailRefundBtn?.addEventListener(
  'click',
  async () => {

    const ok =
      await confirmAction(
        'Hoàn trả đơn hàng?',
        'Toàn bộ sản phẩm trong đơn sẽ được nhập lại kho.',
        'Hoàn trả'
      );


    if (!ok) {
      return;
    }


    try {

      await api.post(
        `/api/orders/${detailRefundBtn.dataset.orderId}/refund`
      );


      toast(
        'success',
        'Đã hoàn trả đơn hàng'
      );


      setTimeout(
        () => window.location.reload(),
        600
      );

    } catch (err) {

      Swal.fire({
        icon: 'error',

        title:
          'Không thể hoàn trả',

        text:
          err?.message
          || 'Không thể hoàn trả đơn hàng.'
      });
    }
  }
);


// ================= Print =================

document
  .getElementById(
    'btnPrintInvoice'
  )
  ?.addEventListener(
    'click',
    () => window.print()
  );