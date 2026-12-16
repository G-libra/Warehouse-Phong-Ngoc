<div class="max-w-lg">
  <a href="/users" class="text-[13px] text-muted hover:text-ink mb-4 inline-flex items-center gap-1">← Quay lại danh sách</a>

  <form id="userForm" class="bg-surface rounded-lg border border-line p-6 space-y-4">
    <div>
      <label class="block text-[13px] font-medium mb-1.5">Tên đăng nhập *</label>
      <input
        name="username"
        autocomplete="username"
        required
        class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
      >
    </div>
    <div>
      <label class="block text-[13px] font-medium mb-1.5">Mật khẩu *</label>
      <input
        name="password"
        type="password"
        autocomplete="new-password"
        required
        minlength="6"
        class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
      >
    </div>
    <div>
      <label class="block text-[13px] font-medium mb-1.5">Họ tên *</label>
      <input name="full_name" required class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent">
    </div>
    <div class="grid grid-cols-2 gap-4">
      <div>
        <label class="block text-[13px] font-medium mb-1.5">Email</label>
        <input name="email" type="email" class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent">
      </div>
      <div>
        <label class="block text-[13px] font-medium mb-1.5">Điện thoại</label>
        <input
          name="phone"
          type="tel"
          maxlength="30"
          autocomplete="tel"
          class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
        >
      </div>
    </div>
    <div>
      <label class="block text-[13px] font-medium mb-1.5">Vai trò *</label>
      <select name="role" required class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none">
        <option value="admin">Quản trị viên (toàn quyền)</option>
        <option value="manager">Quản lý kho (sản phẩm, kho, báo cáo)</option>
        <option value="cashier" selected>Nhân viên bán hàng (chỉ POS + đơn của mình)</option>
        <option value="customer">Khách hàng (mua hàng và đặt đơn)</option>
        <option value="viewer">Chỉ xem</option>
      </select>
    </div>
    <div class="flex justify-end gap-3 pt-2 border-t border-line">
      <a href="/users" class="h-10 px-4 flex items-center rounded-md border border-line text-[13.5px]">Hủy</a>
      <button type="submit" class="h-10 px-5 rounded-md bg-accent hover:bg-accent-hover text-white text-[13.5px] font-semibold">Tạo người dùng</button>
    </div>
  </form>
</div>

<script type="module">
  import api from '/assets/js/api.js';

  const form = document.getElementById('userForm');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const data = Object.fromEntries(new FormData(form));

    // Chuẩn hóa dữ liệu trước khi gửi
    data.username = (data.username || '').trim();
    data.full_name = (data.full_name || '').trim();
    data.email = (data.email || '').trim();
    data.phone = (data.phone || '').trim();

    if (!data.email) data.email = null;
    if (!data.phone) data.phone = null;

    // Không cho gửi phone > 30 ký tự
    if (data.phone && data.phone.length > 30) {
      alert(
        `Số điện thoại đang có ${data.phone.length} ký tự, vượt quá giới hạn 30.\n\n` +
        `Giá trị thực tế: ${data.phone}`
      );
      return;
    }

    console.log('[USER CREATE] data gửi lên:', data);
    console.log('[USER CREATE] phone:', JSON.stringify(data.phone));
    console.log('[USER CREATE] phone length:', data.phone?.length ?? 0);

    const submitButton = form.querySelector('button[type="submit"]');
    submitButton.disabled = true;
    submitButton.textContent = 'Đang lưu...';

    try {
      await api.post('/api/users', data);

      alert('Đã tạo người dùng mới.');
      window.location.href = '/users';
    } catch (err) {
      console.error('[USER CREATE] lỗi:', err);
      console.error('[USER CREATE] response data:', err.data);
      console.error(
        '[USER CREATE] response data JSON:',
        JSON.stringify(err.data, null, 2)
      );

      const message = err.data
        ? Object.values(err.data).flat().join('\n')
        : err.message;

      alert(message || 'Không thể tạo người dùng.');

      submitButton.disabled = false;
      submitButton.textContent = 'Tạo người dùng';
    }
  });
</script>
