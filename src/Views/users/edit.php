<?php /** @var array $user */ ?>
<div class="max-w-lg">
  <a href="/users" class="text-[13px] text-muted hover:text-ink mb-4 inline-flex items-center gap-1">← Quay lại danh sách</a>

  <form id="userForm" data-user-id="<?= $user['id'] ?>" class="bg-surface rounded-lg border border-line p-6 space-y-4">
    <div>
      <label class="block text-[13px] font-medium mb-1.5">Tên đăng nhập</label>
      <input value="<?= e($user['username']) ?>" disabled class="w-full h-10 px-3 rounded-md border border-line bg-bg text-muted text-[14px]">
    </div>
    <div>
      <label class="block text-[13px] font-medium mb-1.5">Mật khẩu mới (bỏ trống nếu không đổi)</label>
      <input name="password" type="password" minlength="6" autocomplete="new-password" class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent">
    </div>
    <div>
      <label class="block text-[13px] font-medium mb-1.5">Họ tên *</label>
      <input name="full_name" required value="<?= e($user['full_name']) ?>" class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent">
    </div>
    <div class="grid grid-cols-2 gap-4">
      <div>
        <label class="block text-[13px] font-medium mb-1.5">Email</label>
        <input name="email" type="email" value="<?= e($user['email']) ?>" class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent">
      </div>
      <div>
        <label class="block text-[13px] font-medium mb-1.5">Điện thoại</label>
        <input name="phone" value="<?= e($user['phone']) ?>" class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent">
      </div>
    </div>
    <div class="grid grid-cols-2 gap-4">
      <div>
        <label class="block text-[13px] font-medium mb-1.5">Vai trò *</label>
        <select name="role" required class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none">
          <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Quản trị viên</option>
          <option value="manager" <?= $user['role'] === 'manager' ? 'selected' : '' ?>>Quản lý kho</option>
          <option value="cashier" <?= $user['role'] === 'cashier' ? 'selected' : '' ?>>Nhân viên bán hàng</option>
          <option value="customer" <?= $user['role'] === 'customer' ? 'selected' : '' ?>>Khách hàng</option>
          <option value="viewer" <?= $user['role'] === 'viewer' ? 'selected' : '' ?>>Chỉ xem</option>
        </select>
      </div>
      <div>
        <label class="block text-[13px] font-medium mb-1.5">Trạng thái</label>
        <select name="status" class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none">
          <option value="active" <?= $user['status'] === 'active' ? 'selected' : '' ?>>Hoạt động</option>
          <option value="inactive" <?= $user['status'] === 'inactive' ? 'selected' : '' ?>>Khóa tài khoản</option>
        </select>
      </div>
    </div>
    <div class="flex justify-end gap-3 pt-2 border-t border-line">
      <a href="/users" class="h-10 px-4 flex items-center rounded-md border border-line text-[13.5px]">Hủy</a>
      <button type="submit" class="h-10 px-5 rounded-md bg-accent hover:bg-accent-hover text-white text-[13.5px] font-semibold">Lưu thay đổi</button>
    </div>
  </form>
</div>

<script type="module">
  import api from '/assets/js/api.js';

  const form = document.getElementById('userForm');

  if (!form) {
    throw new Error('Không tìm thấy form người dùng.');
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const submitButton = form.querySelector('button[type="submit"]');

    if (submitButton) {
      submitButton.disabled = true;
      submitButton.dataset.originalText = submitButton.textContent;
      submitButton.textContent = 'Đang lưu...';
    }

    const data = Object.fromEntries(
      new FormData(form)
    );

    /*
     * Bỏ password nếu người dùng không muốn đổi.
     */
    if (!data.password) {
      delete data.password;
    }

    /*
     * Chuẩn hóa các field text.
     */
    for (const field of [
      'full_name',
      'email',
      'phone',
    ]) {
      if (typeof data[field] === 'string') {
        data[field] = data[field].trim();
      }
    }

    /*
     * Empty email/phone gửi null.
     */
    if (data.email === '') {
      data.email = null;
    }

    if (data.phone === '') {
      data.phone = null;
    }

    try {
      await api.put(
        '/api/users/' + form.dataset.userId,
        data
      );

      alert('Đã lưu thay đổi.');

      window.location.href = '/users';
    } catch (err) {
      const message = err.data
        ? Object.values(err.data)
            .flat()
            .join('\n')
        : (
          err.message
          || 'Không thể lưu thay đổi.'
        );

      alert(message);

      console.error(
        '[USER EDIT]',
        err
      );
    } finally {
      if (submitButton) {
        submitButton.disabled = false;
        submitButton.textContent =
          submitButton.dataset.originalText
          || 'Lưu thay đổi';
      }
    }
  });
</script>
