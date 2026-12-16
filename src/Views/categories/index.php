<?php
/** @var array $categories */
?>
<div id="categoryPage">

  <div class="flex justify-end mb-5">
    <button
        type="button"
        id="btnCreateCategory"
        class="h-10 px-4 rounded-md bg-accent hover:bg-accent-hover text-white text-[13.5px] font-semibold"
      >
        + Thêm danh mục
    </button>
  </div>

  <div class="bg-surface rounded-lg border border-line overflow-hidden">
    <table class="w-full text-[13.5px]">
      <thead>
        <tr class="bg-[#F0F2F1] text-muted text-left">
          <th class="px-5 py-2.5 font-semibold">Tên danh mục</th>
          <th class="px-5 py-2.5 font-semibold">Mô tả</th>
          <th class="px-5 py-2.5 font-semibold text-right">Số sản phẩm</th>
          <th class="px-5 py-2.5 font-semibold w-32">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($categories as $c): ?>
          <tr class="border-b border-[#EDEFEE] hover:bg-[#FAFBFA]">
            <td class="px-5 py-3 font-medium text-ink"><?= e($c['name']) ?></td>
            <td class="px-5 py-3 text-muted"><?= e($c['description'] ?: '—') ?></td>
            <td class="px-5 py-3 text-right tabular"><?= (int) $c['product_count'] ?></td>
            <td class="px-5 py-3">
              <div class="flex gap-2">
                <button
                    type="button"
                    data-edit-category='<?= htmlspecialchars(json_encode($c, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES) ?>'
                    class="text-[12.5px] font-medium text-accent hover:underline"
                  >
                    Sửa
                </button>
                <button data-delete-url="/api/categories/<?= $c['id'] ?>" data-delete-label="danh mục &quot;<?= e($c['name']) ?>&quot;" class="text-[12.5px] font-medium text-bad hover:underline">Xóa</button>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($categories)): ?>
          <tr><td colspan="4" class="px-5 py-8 text-center text-muted">Chưa có danh mục nào</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Modal -->
  <div
    id="categoryModal"
    class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4"
  >
    <div class="bg-white rounded-lg w-full max-w-md p-6">
      <h3 id="categoryModalTitle" class="font-semibold text-[16px] mb-4">
        Thêm danh mục
      </h3>
      <form id="categoryForm">
        <label class="block text-[13px] font-medium mb-1.5">Tên danh mục *</label>
        <input
          id="categoryName"
          name="name"
          required
          maxlength="120"
          class="w-full h-10 px-3 mb-4 rounded-md border border-line text-[14px] outline-none focus:border-accent"
        >
        <label class="block text-[13px] font-medium mb-1.5">Mô tả</label>
        <textarea
          id="categoryDescription"
          name="description"
          rows="3"
          class="w-full px-3 py-2 mb-5 rounded-md border border-line text-[14px] outline-none focus:border-accent"
        ></textarea>
        <div class="flex justify-end gap-2">
          <button
              type="button"
              id="btnCloseCategoryModal"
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

  const modal = document.getElementById('categoryModal');
  const modalTitle = document.getElementById('categoryModalTitle');
  const form = document.getElementById('categoryForm');

  const nameInput = document.getElementById('categoryName');
  const descriptionInput = document.getElementById('categoryDescription');

  const createButton = document.getElementById('btnCreateCategory');
  const closeButton = document.getElementById('btnCloseCategoryModal');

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
      modalTitle.textContent = 'Thêm danh mục';
    }
  }

  function openCreate() {
    editingId = null;

    form?.reset();

    if (modalTitle) {
      modalTitle.textContent = 'Thêm danh mục';
    }

    openModal();
  }

  function openEdit(category) {
    editingId = Number(category.id);

    if (modalTitle) {
      modalTitle.textContent = 'Sửa danh mục';
    }

    if (nameInput) {
      nameInput.value = category.name || '';
    }

    if (descriptionInput) {
      descriptionInput.value = category.description || '';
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
    const button = event.target.closest('[data-edit-category]');

    if (!button) {
      return;
    }

    try {
      const category = JSON.parse(
        button.dataset.editCategory
      );

      openEdit(category);
    } catch (error) {
      console.error(
        '[CATEGORY] Không đọc được dữ liệu danh mục:',
        error
      );

      Swal.fire({
        icon: 'error',
        title: 'Không thể mở danh mục',
        text: 'Dữ liệu danh mục không hợp lệ.',
      });
    }
  });

  form?.addEventListener('submit', async (event) => {
    event.preventDefault();

    const data = {
      name: nameInput?.value.trim() || '',
      description: descriptionInput?.value.trim() || null,
    };

    if (!data.name) {
      Swal.fire({
        icon: 'warning',
        title: 'Thiếu thông tin',
        text: 'Vui lòng nhập tên danh mục.',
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
          '/api/categories/' + editingId,
          data
        );
      } else {
        await api.post(
          '/api/categories',
          data
        );
      }

      toast(
        'success',
        editingId
          ? 'Đã cập nhật danh mục'
          : 'Đã thêm danh mục'
      );

      closeModal();

      setTimeout(() => {
        window.location.reload();
      }, 500);

    } catch (error) {
      console.error('[CATEGORY] Lỗi lưu:', error);
      console.error('[CATEGORY] Response:', error.data);

      const message = error.data
        ? Object.values(error.data).flat().join('\n')
        : error.message;

      Swal.fire({
        icon: 'error',
        title: editingId
          ? 'Không thể cập nhật'
          : 'Không thể thêm danh mục',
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
