<?php
/** @var array $result */
/** @var string $search */
$suppliers = $result['data'];
?>
<div id="supplierPage">

  <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <form method="GET" class="flex-1 max-w-sm">
      <input type="text" name="search" value="<?= e($search) ?>" placeholder="Tìm theo tên, SĐT..."
             class="w-full h-10 px-3.5 rounded-md border border-line text-[13.5px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20">
    </form>
    <button
        type="button"
        id="btnCreateSupplier"
        class="h-10 px-4 rounded-md bg-accent hover:bg-accent-hover text-white text-[13.5px] font-semibold"
      >
        + Thêm nhà cung cấp
    </button>
  </div>

  <div class="bg-surface rounded-lg border border-line overflow-hidden">
    <table class="w-full text-[13.5px]">
      <thead>
        <tr class="bg-[#F0F2F1] text-muted text-left">
          <th class="px-5 py-2.5 font-semibold">Tên nhà cung cấp</th>
          <th class="px-5 py-2.5 font-semibold">Điện thoại</th>
          <th class="px-5 py-2.5 font-semibold">Email</th>
          <th class="px-5 py-2.5 font-semibold">Trạng thái</th>
          <th class="px-5 py-2.5 font-semibold w-40">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($suppliers as $s): ?>
          <tr class="border-b border-[#EDEFEE] hover:bg-[#FAFBFA]">
            <td class="px-5 py-3 font-medium text-ink"><a href="/suppliers/<?= $s['id'] ?>" class="hover:text-accent"><?= e($s['name']) ?></a></td>
            <td class="px-5 py-3"><?= e($s['phone'] ?: '—') ?></td>
            <td class="px-5 py-3"><?= e($s['email'] ?: '—') ?></td>
            <td class="px-5 py-3">
              <?= $s['status'] === 'active'
                ? '<span class="inline-flex px-2 py-0.5 rounded-full text-[12px] font-medium bg-ok/10 text-ok">Hoạt động</span>'
                : '<span class="inline-flex px-2 py-0.5 rounded-full text-[12px] font-medium bg-muted/10 text-muted">Ngừng</span>' ?>
            </td>
            <td class="px-5 py-3">
              <div class="flex gap-2">
                <a href="/suppliers/<?= $s['id'] ?>" class="text-[12.5px] font-medium text-ink hover:underline">Xem</a>
                <button
                    type="button"
                    data-edit-supplier='<?= htmlspecialchars(json_encode($s, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES) ?>'
                    class="text-[12.5px] font-medium text-accent hover:underline"
                  >
                    Sửa
                </button>
                <button data-delete-url="/api/suppliers/<?= $s['id'] ?>" data-delete-label="nhà cung cấp &quot;<?= e($s['name']) ?>&quot;" class="text-[12.5px] font-medium text-bad hover:underline">Xóa</button>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($suppliers)): ?>
          <tr><td colspan="5" class="px-5 py-8 text-center text-muted">Chưa có nhà cung cấp nào</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Modal -->
    <div
      id="supplierModal"
      class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4"
    >
    <div class="bg-white rounded-lg w-full max-w-lg p-6">
      <h3 id="supplierModalTitle" class="font-semibold text-[16px] mb-4">
        Thêm nhà cung cấp
      </h3>
      <form id="supplierForm" class="grid md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
          <label class="block text-[13px] font-medium mb-1.5">Tên nhà cung cấp *</label>
          <input
            id="supplierName"
            name="name"
            required
            maxlength="150"
            class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
          >
        </div>
        <div>
          <label class="block text-[13px] font-medium mb-1.5">Điện thoại</label>
          <input
            id="supplierPhone"
            name="phone"
            type="tel"
            maxlength="30"
            class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
          >
        </div>
        <div>
          <label class="block text-[13px] font-medium mb-1.5">Email</label>
          <input
            id="supplierEmail"
            name="email"
            type="email"
            class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
          >
        </div>
        <div class="md:col-span-2">
          <label class="block text-[13px] font-medium mb-1.5">Địa chỉ</label>
          <input
            id="supplierAddress"
            name="address"
            maxlength="255"
            class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
          >
        </div>
        <div>
          <label class="block text-[13px] font-medium mb-1.5">Mã số thuế</label>
          <input
            id="supplierTaxCode"
            name="tax_code"
            maxlength="50"
            class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
          >
        </div>
        <div>
          <label class="block text-[13px] font-medium mb-1.5">Trạng thái</label>
          <select
            id="supplierStatus"
            name="status"
            class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none"
          >
            <option value="active">Hoạt động</option>
            <option value="inactive">Ngừng</option>
          </select>
        </div>
        <div class="md:col-span-2 flex justify-end gap-2 pt-2">
          <button
              type="button"
              id="btnCloseSupplierModal"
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

  const modal = document.getElementById('supplierModal');
  const modalTitle = document.getElementById('supplierModalTitle');
  const form = document.getElementById('supplierForm');

  const nameInput = document.getElementById('supplierName');
  const phoneInput = document.getElementById('supplierPhone');
  const emailInput = document.getElementById('supplierEmail');
  const addressInput = document.getElementById('supplierAddress');
  const taxCodeInput = document.getElementById('supplierTaxCode');
  const statusInput = document.getElementById('supplierStatus');

  const createButton = document.getElementById('btnCreateSupplier');
  const closeButton = document.getElementById('btnCloseSupplierModal');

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
      modalTitle.textContent = 'Thêm nhà cung cấp';
    }

    if (statusInput) {
      statusInput.value = 'active';
    }
  }

  function openCreate() {
    editingId = null;

    form?.reset();

    if (statusInput) {
      statusInput.value = 'active';
    }

    if (modalTitle) {
      modalTitle.textContent = 'Thêm nhà cung cấp';
    }

    openModal();
  }

  function openEdit(supplier) {
    editingId = Number(supplier.id);

    if (modalTitle) {
      modalTitle.textContent = 'Sửa nhà cung cấp';
    }

    if (nameInput) {
      nameInput.value = supplier.name || '';
    }

    if (phoneInput) {
      phoneInput.value = supplier.phone || '';
    }

    if (emailInput) {
      emailInput.value = supplier.email || '';
    }

    if (addressInput) {
      addressInput.value = supplier.address || '';
    }

    if (taxCodeInput) {
      taxCodeInput.value = supplier.tax_code || '';
    }

    if (statusInput) {
      statusInput.value = supplier.status || 'active';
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
    const button = event.target.closest('[data-edit-supplier]');

    if (!button) {
      return;
    }

    try {
      const supplier = JSON.parse(
        button.dataset.editSupplier
      );

      openEdit(supplier);
    } catch (error) {
      console.error(
        '[SUPPLIER] Không đọc được dữ liệu nhà cung cấp:',
        error
      );

      Swal.fire({
        icon: 'error',
        title: 'Không thể mở nhà cung cấp',
        text: 'Dữ liệu nhà cung cấp không hợp lệ.',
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
      tax_code: taxCodeInput?.value.trim() || null,
      status: statusInput?.value || 'active',
    };

    if (!data.name) {
      Swal.fire({
        icon: 'warning',
        title: 'Thiếu thông tin',
        text: 'Vui lòng nhập tên nhà cung cấp.',
      });

      nameInput?.focus();
      return;
    }

    const submitButton = form.querySelector(
      'button[type="submit"]'
    );

    if (submitButton) {
      submitButton.disabled = true;
      submitButton.textContent = 'Đang lưu...';
    }

    try {
      if (editingId) {
        await api.put(
          '/api/suppliers/' + editingId,
          data
        );
      } else {
        await api.post(
          '/api/suppliers',
          data
        );
      }

      toast(
        'success',
        editingId
          ? 'Đã cập nhật nhà cung cấp'
          : 'Đã thêm nhà cung cấp'
      );

      closeModal();

      setTimeout(() => {
        window.location.reload();
      }, 500);

    } catch (error) {
      console.error('[SUPPLIER] Lỗi lưu:', error);
      console.error('[SUPPLIER] Response:', error.data);

      const message = error.data
        ? Object.values(error.data).flat().join('\n')
        : error.message;

      Swal.fire({
        icon: 'error',
        title: editingId
          ? 'Không thể cập nhật'
          : 'Không thể thêm nhà cung cấp',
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
