<?php

/** @var array $user */
/** @var array|null $customer */

$roleLabels = [
    'admin'    => 'Quản trị viên',
    'manager'  => 'Quản lý kho',
    'cashier'  => 'Nhân viên bán hàng',
    'customer' => 'Khách hàng',
    'viewer'   => 'Chỉ xem',
];

$statusLabels = [
    'active'   => 'Hoạt động',
    'inactive' => 'Đã khóa',
];

$role = $user['role'] ?? '';
$status = $user['status'] ?? '';

$roleLabel = $roleLabels[$role] ?? $role;
$statusLabel = $statusLabels[$status] ?? $status;
?>

<div class="max-w-3xl">

  <div class="mb-6">
    <h2 class="font-display font-bold text-[22px] text-ink">
      Tài khoản của tôi
    </h2>

    <p class="text-[13px] text-muted mt-1">
      Quản lý thông tin cá nhân và mật khẩu đăng nhập.
    </p>
  </div>


  <!-- ================= THÔNG TIN TÀI KHOẢN ================= -->

  <div class="bg-surface rounded-lg border border-line overflow-hidden mb-6">

    <div class="px-5 py-4 border-b border-line">
      <h3 class="font-semibold text-[15px]">
        Thông tin tài khoản
      </h3>

      <p class="text-[12.5px] text-muted mt-1">
        Bạn có thể tự cập nhật thông tin cá nhân. Vai trò và trạng thái
        tài khoản do hệ thống quản lý.
      </p>
    </div>


    <form id="accountInfoForm" class="p-5 space-y-4">

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Tên đăng nhập
          </label>

          <input
            type="text"
            value="<?= e($user['username'] ?? '') ?>"
            disabled
            class="w-full h-10 px-3 rounded-md border border-line bg-bg text-muted text-[14px]"
          >
        </div>


        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Vai trò
          </label>

          <input
            type="text"
            value="<?= e($roleLabel) ?>"
            disabled
            class="w-full h-10 px-3 rounded-md border border-line bg-bg text-muted text-[14px]"
          >
        </div>

      </div>


      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Họ và tên *
          </label>

          <input
            id="accountFullName"
            name="full_name"
            type="text"
            required
            maxlength="120"
            value="<?= e($user['full_name'] ?? '') ?>"
            class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
          >
        </div>


        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Trạng thái
          </label>

          <input
            type="text"
            value="<?= e($statusLabel) ?>"
            disabled
            class="w-full h-10 px-3 rounded-md border border-line bg-bg text-muted text-[14px]"
          >
        </div>

      </div>


      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Email
          </label>

          <input
            id="accountEmail"
            name="email"
            type="email"
            maxlength="120"
            value="<?= e($user['email'] ?? '') ?>"
            class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
          >
        </div>


        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Số điện thoại
          </label>

          <input
            id="accountPhone"
            name="phone"
            type="tel"
            maxlength="30"
            value="<?= e($user['phone'] ?? '') ?>"
            class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
          >
        </div>

      </div>


      <?php if ($role === 'customer' && $customer): ?>
        <div class="pt-3 border-t border-line">
          <div class="text-[12px] text-muted">
            Hồ sơ khách hàng
          </div>

          <div class="text-[13px] text-ink mt-1">
            Hồ sơ khách hàng #<?= (int) $customer['id'] ?>
          </div>
        </div>
      <?php endif; ?>


      <div class="flex justify-end pt-2 border-t border-line">

        <button
          type="submit"
          id="btnSaveAccountInfo"
          class="h-10 px-5 rounded-md bg-accent hover:bg-accent-hover text-white text-[13.5px] font-semibold"
        >
          Lưu thông tin
        </button>

      </div>

    </form>
  </div>


  <!-- ================= ĐỔI MẬT KHẨU ================= -->

  <div class="bg-surface rounded-lg border border-line overflow-hidden">

    <div class="px-5 py-4 border-b border-line">

      <h3 class="font-semibold text-[15px]">
        Đổi mật khẩu
      </h3>

      <p class="text-[12.5px] text-muted mt-1">
        Nhập mật khẩu hiện tại để xác nhận trước khi đổi mật khẩu mới.
      </p>

    </div>


    <form id="accountPasswordForm" class="p-5 space-y-4">

      <div>
        <label class="block text-[13px] font-medium mb-1.5">
          Mật khẩu hiện tại *
        </label>

        <input
          id="currentPassword"
          name="current_password"
          type="password"
          required
          autocomplete="current-password"
          class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
        >
      </div>


      <div>
        <label class="block text-[13px] font-medium mb-1.5">
          Mật khẩu mới *
        </label>

        <input
          id="newPassword"
          name="new_password"
          type="password"
          required
          minlength="6"
          autocomplete="new-password"
          class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
        >
      </div>


      <div>
        <label class="block text-[13px] font-medium mb-1.5">
          Xác nhận mật khẩu mới *
        </label>

        <input
          id="passwordConfirmation"
          name="password_confirmation"
          type="password"
          required
          minlength="6"
          autocomplete="new-password"
          class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
        >

        <p
          id="passwordMatchMessage"
          class="hidden mt-1.5 text-[12px]"
        ></p>
      </div>


      <div class="flex justify-end pt-2 border-t border-line">

        <button
          type="submit"
          id="btnChangePassword"
          class="h-10 px-5 rounded-md bg-brand text-white text-[13.5px] font-semibold"
        >
          Đổi mật khẩu
        </button>

      </div>

    </form>

  </div>

</div>


<script type="module">

  import api from '/assets/js/api.js';


  const infoForm =
    document.getElementById('accountInfoForm');

  const passwordForm =
    document.getElementById('accountPasswordForm');


  /*
   * ==========================================================
   * CẬP NHẬT THÔNG TIN
   * ==========================================================
   */

  infoForm?.addEventListener(
    'submit',
    async (event) => {
      event.preventDefault();

      const button =
        document.getElementById(
          'btnSaveAccountInfo'
        );

      const data = {
        full_name:
          document
            .getElementById('accountFullName')
            ?.value
            .trim() || '',

        email:
          document
            .getElementById('accountEmail')
            ?.value
            .trim() || null,

        phone:
          document
            .getElementById('accountPhone')
            ?.value
            .trim() || null,
      };

      if (!data.full_name) {
        Swal.fire({
          icon: 'warning',
          title: 'Thiếu thông tin',
          text: 'Vui lòng nhập họ và tên.',
        });

        return;
      }

      if (button) {
        button.disabled = true;
        button.textContent = 'Đang lưu...';
      }

      try {

        await api.put(
          '/api/account',
          data
        );

        await Swal.fire({
          icon: 'success',
          title: 'Đã lưu thông tin',
          text: 'Thông tin tài khoản đã được cập nhật.',
          confirmButtonText: 'Đóng',
        });

        window.location.reload();

      } catch (error) {

        const message =
          error?.data
            ? Object.values(error.data)
                .flat()
                .join('\n')
            : (
                error?.message
                || 'Không thể cập nhật thông tin tài khoản.'
              );

        Swal.fire({
          icon: 'error',
          title: 'Không thể cập nhật',
          text: message,
        });

      } finally {

        if (button) {
          button.disabled = false;
          button.textContent = 'Lưu thông tin';
        }

      }
    }
  );


  /*
   * ==========================================================
   * KIỂM TRA MẬT KHẨU
   * ==========================================================
   */

  const currentPassword =
    document.getElementById('currentPassword');

  const newPassword =
    document.getElementById('newPassword');

  const passwordConfirmation =
    document.getElementById(
      'passwordConfirmation'
    );

  const passwordMatchMessage =
    document.getElementById(
      'passwordMatchMessage'
    );


  function checkPasswordMatch() {

    if (
      !newPassword
      || !passwordConfirmation
      || !passwordMatchMessage
    ) {
      return true;
    }

    if (!passwordConfirmation.value) {
      passwordMatchMessage.classList.add(
        'hidden'
      );

      passwordConfirmation.setCustomValidity('');

      return true;
    }

    if (
      newPassword.value
      !== passwordConfirmation.value
    ) {

      passwordMatchMessage.textContent =
        'Mật khẩu xác nhận không trùng khớp.';

      passwordMatchMessage.className =
        'mt-1.5 text-[12px] text-red-600';

      passwordConfirmation.setCustomValidity(
        'Mật khẩu xác nhận không trùng khớp.'
      );

      return false;
    }

    passwordMatchMessage.textContent =
      'Mật khẩu trùng khớp.';

    passwordMatchMessage.className =
      'mt-1.5 text-[12px] text-green-600';

    passwordConfirmation.setCustomValidity('');

    return true;
  }


  newPassword?.addEventListener(
    'input',
    checkPasswordMatch
  );

  passwordConfirmation?.addEventListener(
    'input',
    checkPasswordMatch
  );


  /*
   * ==========================================================
   * ĐỔI MẬT KHẨU
   * ==========================================================
   */

  passwordForm?.addEventListener(
    'submit',
    async (event) => {

      event.preventDefault();

      if (!checkPasswordMatch()) {
        passwordConfirmation?.focus();
        return;
      }

      const button =
        document.getElementById(
          'btnChangePassword'
        );

      const data = {
        current_password:
          currentPassword?.value || '',

        new_password:
          newPassword?.value || '',

        password_confirmation:
          passwordConfirmation?.value || '',
      };

      if (button) {
        button.disabled = true;
        button.textContent = 'Đang xử lý...';
      }

      try {

        await api.put(
          '/api/account/password',
          data
        );

        passwordForm.reset();

        passwordMatchMessage?.classList.add(
          'hidden'
        );

        await Swal.fire({
          icon: 'success',
          title: 'Đổi mật khẩu thành công',
          text: 'Mật khẩu mới đã được áp dụng.',
          confirmButtonText: 'Đóng',
        });

      } catch (error) {

        const message =
          error?.data
            ? Object.values(error.data)
                .flat()
                .join('\n')
            : (
                error?.message
                || 'Không thể đổi mật khẩu.'
              );

        Swal.fire({
          icon: 'error',
          title: 'Không thể đổi mật khẩu',
          text: message,
        });

      } finally {

        if (button) {
          button.disabled = false;
          button.textContent = 'Đổi mật khẩu';
        }

      }
    }
  );

</script>