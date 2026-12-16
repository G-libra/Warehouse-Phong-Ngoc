<?php

/** @var string $csrfToken */
/** @var array $flash */

$shopLogo = \App\Models\Setting::get('shop_logo', '');
$shopName = \App\Models\Setting::get(
    'shop_name',
    'Công Ty TNHH Phong Ngọc'
);

$errorMessages = $flash['error'] ?? [];
$successMessages = $flash['success'] ?? [];

?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Đăng ký tài khoản · <?= e($shopName) ?></title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link
  href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@700;800&display=swap"
  rel="stylesheet"
>

<script src="https://cdn.tailwindcss.com"></script>

<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          sans: ['Inter', 'sans-serif'],
          display: ['Manrope', 'sans-serif']
        },
        colors: {
          brand: {
            DEFAULT: '#1F4B43',
            dark: '#163832'
          },
          accent: {
            DEFAULT: '#C2571B',
            hover: '#A8480F'
          },
          ink: '#171A21',
          muted: '#5B6169',
          line: '#E1E4E8',
        },
      }
    }
  };
</script>

<script src="https://cdn.jsdelivr.net/npm/[email protected]/dist/sweetalert2.all.min.js"></script>
</head>

<body
  class="min-h-screen bg-brand-dark font-sans flex items-center justify-center p-4"
  style="background: radial-gradient(circle at 15% 20%, #2C6358 0%, #163832 55%, #101E1B 100%);"
>

  <div class="w-full max-w-[880px] bg-white rounded-xl shadow-2xl overflow-hidden grid md:grid-cols-2">

    <!-- Left: brand panel -->
    <div class="hidden md:flex flex-col justify-between p-10 bg-brand text-white">

      <div>
        <?php if (!empty($shopLogo)): ?>

          <img
            src="<?= e($shopLogo) ?>"
            alt="<?= e($shopName) ?>"
            class="w-10 h-10 rounded-lg object-cover mb-8"
          >

        <?php else: ?>

          <div
            class="w-10 h-10 rounded-lg bg-accent flex items-center justify-center font-display font-bold text-lg mb-8"
          >
            PN
          </div>

        <?php endif; ?>

        <h1 class="font-display font-extrabold text-[26px] leading-tight mb-3">
          <?= e($shopName) ?>
        </h1>

        <p class="text-white/70 text-[14px] leading-relaxed">
          Theo dõi sản phẩm, mua hàng nhanh chóng và đặt đơn thuận tiện.
        </p>
      </div>

      <div class="text-white/50 text-[12px]">
        Công Ty TNHH Phong Ngọc
      </div>

    </div>

    <!-- Right: register form -->
    <div class="p-8 md:p-10 flex flex-col justify-center">

      <h2 class="font-display font-bold text-[22px] text-ink mb-1">
        Đăng ký tài khoản
      </h2>

      <p class="text-muted text-[13px] mb-6">
        Tạo tài khoản để mua hàng và đặt đơn
      </p>

      <form
        action="/register"
        method="POST"
        class="space-y-4"
      >

        <input
          type="hidden"
          name="_csrf"
          value="<?= e($csrfToken) ?>"
        >

        <!-- Username -->
        <div>
          <label
            class="block text-[13px] font-medium text-ink mb-1.5"
          >
            Tên đăng nhập *
          </label>

          <input
            type="text"
            name="username"
            required
            autocomplete="username"
            maxlength="50"
            class="w-full h-11 px-3.5 rounded-md border border-line focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none text-[14px]"
            placeholder="Nhập tên đăng nhập"
          >
        </div>

            <!-- Password -->
        <div>
            <label
                class="block text-[13px] font-medium text-ink mb-1.5"
            >
                Mật khẩu *
            </label>

            <input
                type="password"
                name="password"
                required
                minlength="6"
                autocomplete="new-password"
                class="w-full h-11 px-3.5 rounded-md border border-line focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none text-[14px]"
                placeholder="Ít nhất 6 ký tự"
            >
            </div>

            <div>
            <label
                class="block text-[13px] font-medium text-ink mb-1.5"
            >
                Xác nhận mật khẩu *
            </label>

            <input
                type="password"
                name="password_confirmation"
                required
                minlength="6"
                autocomplete="new-password"
                class="w-full h-11 px-3.5 rounded-md border border-line focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none text-[14px]"
                placeholder="Nhập lại mật khẩu"
            >

            <p
                id="passwordMatchMessage"
                class="hidden mt-1.5 text-[12px]"
            ></p>
        </div>

        <!-- Full name -->
        <div>
          <label
            class="block text-[13px] font-medium text-ink mb-1.5"
          >
            Họ và tên *
          </label>

          <input
            type="text"
            name="full_name"
            required
            maxlength="120"
            autocomplete="name"
            class="w-full h-11 px-3.5 rounded-md border border-line focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none text-[14px]"
            placeholder="Nhập họ và tên"
          >
        </div>

        <!-- Email + phone -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

          <div>
            <label
              class="block text-[13px] font-medium text-ink mb-1.5"
            >
              Email
            </label>

            <input
              type="email"
              name="email"
              autocomplete="email"
              class="w-full h-11 px-3.5 rounded-md border border-line focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none text-[14px]"
              placeholder="example@email.com"
            >
          </div>

          <div>
            <label
              class="block text-[13px] font-medium text-ink mb-1.5"
            >
              Điện thoại
            </label>

            <input
              type="tel"
              name="phone"
              maxlength="30"
              autocomplete="tel"
              class="w-full h-11 px-3.5 rounded-md border border-line focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none text-[14px]"
              placeholder="Số điện thoại"
            >
          </div>

        </div>

        <!-- Role -->
        <div>
          <label
            class="block text-[13px] font-medium text-ink mb-1.5"
          >
            Loại tài khoản *
          </label>

          <select
            name="role"
            required
            class="w-full h-11 px-3.5 rounded-md border border-line focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none text-[14px] bg-white"
          >
            <option value="customer">
              Khách hàng — mua hàng và đặt đơn
            </option>

            <option value="cashier">
              Nhân viên bán hàng — cần Admin phê duyệt
            </option>
          </select>
        </div>

        <!-- Role information -->
        <div
          class="p-3.5 rounded-md bg-bg border border-line text-[12.5px] text-muted leading-relaxed"
        >
          <div class="mb-2">
            <span class="font-semibold text-ink">
              Khách hàng:
            </span>
            tài khoản được kích hoạt ngay sau khi đăng ký.
            Bạn có thể đăng nhập để mua hàng và đặt đơn.
          </div>

          <div>
            <span class="font-semibold text-ink">
              Nhân viên bán hàng:
            </span>
            tài khoản sẽ chờ Admin phê duyệt trước khi có thể đăng nhập.
          </div>
        </div>

        <!-- Submit -->
        <button
          type="submit"
          class="w-full h-11 rounded-md bg-accent hover:bg-accent-hover text-white font-semibold text-[14px] transition-colors"
        >
          Đăng ký tài khoản
        </button>

      </form>

      <!-- Login link -->
      <div class="mt-5 text-center text-[13px] text-muted">
        Đã có tài khoản?

        <a
          href="/login"
          class="font-semibold text-accent hover:text-accent-hover hover:underline"
        >
          Đăng nhập
        </a>
      </div>

    </div>

  </div>

<script>
  <?php foreach ($errorMessages as $msg): ?>
    window.addEventListener('DOMContentLoaded', () => {
      Swal.fire({
        icon: 'error',
        title: <?= json_encode($msg, JSON_UNESCAPED_UNICODE) ?>
      });
    });
  <?php endforeach; ?>

  <?php foreach ($successMessages as $msg): ?>
    window.addEventListener('DOMContentLoaded', () => {
      Swal.fire({
        icon: 'success',
        title: <?= json_encode($msg, JSON_UNESCAPED_UNICODE) ?>
      });
    });
  <?php endforeach; ?>
</script>
<script>
  const registerForm = document.querySelector('form[action="/register"]');
  const passwordInput = registerForm?.querySelector('[name="password"]');
  const confirmPasswordInput = registerForm?.querySelector('[name="password_confirmation"]');
  const passwordMatchMessage = document.getElementById('passwordMatchMessage');

  function checkPasswordMatch() {
    if (!passwordInput || !confirmPasswordInput || !passwordMatchMessage) {
      return true;
    }

    if (!confirmPasswordInput.value) {
      passwordMatchMessage.classList.add('hidden');
      confirmPasswordInput.setCustomValidity('');
      return true;
    }

    if (passwordInput.value !== confirmPasswordInput.value) {
      passwordMatchMessage.textContent = 'Mật khẩu xác nhận không trùng khớp.';
      passwordMatchMessage.className = 'mt-1.5 text-[12px] text-red-600';
      confirmPasswordInput.setCustomValidity('Mật khẩu xác nhận không trùng khớp.');
      return false;
    }

    passwordMatchMessage.textContent = 'Mật khẩu trùng khớp.';
    passwordMatchMessage.className = 'mt-1.5 text-[12px] text-green-600';
    confirmPasswordInput.setCustomValidity('');
    return true;
  }

  passwordInput?.addEventListener('input', checkPasswordMatch);
  confirmPasswordInput?.addEventListener('input', checkPasswordMatch);

  registerForm?.addEventListener('submit', (event) => {
    if (!checkPasswordMatch()) {
      event.preventDefault();
      confirmPasswordInput?.focus();
    }
  });
</script>
</body>
</html>