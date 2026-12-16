<?php
/** @var array $result */
/** @var string $search */
$customers = $result['data'];
?>
<div id="customerPage">

  <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <form method="GET" class="flex-1 max-w-sm">
      <input type="text" name="search" value="<?= e($search) ?>" placeholder="Tìm theo tên, SĐT..."
             class="w-full h-10 px-3.5 rounded-md border border-line text-[13.5px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20">
    </form>
    <button
        type="button"
        id="btnCreateCustomer"
        class="h-10 px-4 rounded-md bg-accent hover:bg-accent-hover text-white text-[13.5px] font-semibold"
      >
        + Thêm khách hàng
    </button>
  </div>

  <div class="bg-surface rounded-lg border border-line overflow-hidden">
    <table class="w-full text-[13.5px]">
      <thead>
        <tr class="bg-[#F0F2F1] text-muted text-left">
          <th class="px-5 py-2.5 font-semibold">Tên khách hàng</th>
          <th class="px-5 py-2.5 font-semibold">Điện thoại</th>
          <th class="px-5 py-2.5 font-semibold text-right">Tổng chi tiêu</th>
          <th class="px-5 py-2.5 font-semibold text-right">Điểm tích lũy</th>
          <th class="px-5 py-2.5 font-semibold w-40">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($customers as $c): ?>
          <tr class="border-b border-[#EDEFEE] hover:bg-[#FAFBFA]">
            <td class="px-5 py-3 font-medium text-ink"><a href="/customers/<?= $c['id'] ?>" class="hover:text-accent"><?= e($c['name']) ?></a></td>
            <td class="px-5 py-3"><?= e($c['phone'] ?: '—') ?></td>
            <td class="px-5 py-3 text-right tabular"><?= money($c['total_spent']) ?></td>
            <td class="px-5 py-3 text-right tabular"><?= (int) $c['loyalty_points'] ?></td>
            <td class="px-5 py-3">
              <div class="flex gap-2">
                <a href="/customers/<?= $c['id'] ?>" class="text-[12.5px] font-medium text-ink hover:underline">Xem</a>
                <button
                    type="button"
                    data-edit-customer='<?= htmlspecialchars(json_encode($c, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES) ?>'
                    class="text-[12.5px] font-medium text-accent hover:underline"
                  >
                    Sửa
                </button>
                <?php if (empty($c['user_id'])): ?>
                  <button
                    data-delete-url="/api/customers/<?= $c['id'] ?>"
                    data-delete-label="khách hàng &quot;<?= e($c['name']) ?>&quot;"
                    class="text-[12.5px] font-medium text-bad hover:underline"
                  >
                    Xóa
                  </button>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($customers)): ?>
          <tr><td colspan="5" class="px-5 py-8 text-center text-muted">Chưa có khách hàng nào</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Modal -->
  <div
    id="customerModal"
    class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4"
  >
    <div class="bg-white rounded-lg w-full max-w-md p-6">
      <h3 id="customerModalTitle" class="font-semibold text-[16px] mb-4">
        Thêm khách hàng
      </h3>
      <form id="customerForm">
        <label class="block text-[13px] font-medium mb-1.5">Tên khách hàng *</label>
        <input
          id="customerName"
          name="name"
          required
          class="w-full h-10 px-3 mb-4 rounded-md border border-line text-[14px] outline-none focus:border-accent"
          <label class="block text-[13px] font-medium mb-1.5">Điện thoại</label>
        <input
          id="customerPhone"
          name="phone"
          type="tel"
          maxlength="30"
          class="w-full h-10 px-3 mb-4 rounded-md border border-line text-[14px] outline-none focus:border-accent"
        >
        <label class="block text-[13px] font-medium mb-1.5">Email</label>
        <input
          id="customerEmail"
          name="email"
          type="email"
          class="w-full h-10 px-3 mb-4 rounded-md border border-line text-[14px] outline-none focus:border-accent"
        >
        <label class="block text-[13px] font-medium mb-1.5">Địa chỉ</label>
        <input
          id="customerAddress"
          name="address"
          class="w-full h-10 px-3 mb-5 rounded-md border border-line text-[14px] outline-none focus:border-accent"
        >
        <div class="flex justify-end gap-2">
          <button
              type="button"
              id="btnCloseCustomerModal"
              class="h-10 px-4 rounded-md border border-line text-[13.5px]"
            >
              Hủy
          </button>
          <button type="submit" class="h-10 px-4 rounded-md bg-accent text-white text-[13.5px] font-semibold">Lưu</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script type="module">
  import api from '/assets/js/api.js';
  import { toast } from '/assets/js/app.js';

  const modal = document.getElementById('customerModal');
  const modalTitle = document.getElementById('customerModalTitle');
  const form = document.getElementById('customerForm');

  const nameInput = document.getElementById('customerName');
  const phoneInput = document.getElementById('customerPhone');
  const emailInput = document.getElementById('customerEmail');
  const addressInput = document.getElementById('customerAddress');

  const createButton = document.getElementById('btnCreateCustomer');
  const closeButton = document.getElementById('btnCloseCustomerModal');

  let editingId = null;

  function openModal() {
    modal?.classList.remove('hidden');
    nameInput?.focus();
  }

  function closeModal() {
    modal?.classList.add('hidden');
    editingId = null;

    form?.reset();

    if (modalTitle) {
      modalTitle.textContent = 'Thêm khách hàng';
    }
  }

  function openCreate() {
    editingId = null;

    form?.reset();

    if (modalTitle) {
      modalTitle.textContent = 'Thêm khách hàng';
    }

    openModal();
  }

  function openEdit(customer) {
    editingId = Number(customer.id);

    if (modalTitle) {
      modalTitle.textContent = 'Sửa khách hàng';
    }

    if (nameInput) {
      nameInput.value = customer.name || '';
    }

    if (phoneInput) {
      phoneInput.value = customer.phone || '';
    }

    if (emailInput) {
      emailInput.value = customer.email || '';
    }

    if (addressInput) {
      addressInput.value = customer.address || '';
    }

    openModal();
  }

  createButton?.addEventListener('click', openCreate);

  closeButton?.addEventListener('click', closeModal);

  modal?.addEventListener('click', (event) => {
    if (event.target === modal) {
      closeModal();
    }
  });

  document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-edit-customer]');

    if (!button) {
      return;
    }

    try {
      const customer = JSON.parse(
        button.dataset.editCustomer
      );

      openEdit(customer);
    } catch (error) {
      console.error('[CUSTOMER] Không đọc được dữ liệu khách hàng:', error);

      Swal.fire({
        icon: 'error',
        title: 'Không thể mở khách hàng',
        text: 'Dữ liệu khách hàng không hợp lệ.',
      });
    }
  });

  form?.addEventListener('submit', async (event) => {
    event.preventDefault();

    const data = {
      name: nameInput?.value.trim() || '',
      phone: phoneInput?.value.trim() || null,
      email: emailInput?.value.trim() || null,
      address: addressInput?.value.trim() || null,
    };

    if (!data.name) {
      Swal.fire({
        icon: 'warning',
        title: 'Thiếu thông tin',
        text: 'Vui lòng nhập tên khách hàng.',
      });

      nameInput?.focus();
      return;
    }

    const submitButton = form.querySelector('button[type="submit"]');

    if (submitButton) {
      submitButton.disabled = true;
      submitButton.textContent = 'Đang lưu...';
    }

    try {
      if (editingId) {
        await api.put(
          '/api/customers/' + editingId,
          data
        );
      } else {
        await api.post(
          '/api/customers',
          data
        );
      }

      toast(
        'success',
        editingId
          ? 'Đã cập nhật khách hàng'
          : 'Đã thêm khách hàng'
      );

      closeModal();

      setTimeout(() => {
        window.location.reload();
      }, 500);

    } catch (error) {
      console.error('[CUSTOMER] Lỗi lưu:', error);
      console.error('[CUSTOMER] Response:', error.data);

      const message = error.data
        ? Object.values(error.data).flat().join('\n')
        : error.message;

      Swal.fire({
        icon: 'error',
        title: editingId
          ? 'Không thể cập nhật'
          : 'Không thể thêm khách hàng',
        text: message || 'Có lỗi xảy ra.',
      });

    } finally {
      if (submitButton) {
        submitButton.disabled = false;
        submitButton.textContent = 'Lưu';
      }
    }
  });
</script>
