<?php

/** @var string $csrfToken */
/** @var array $flash */

?>
<!DOCTYPE html>
<html lang="vi">

<head>

  <meta charset="UTF-8">

  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
  >

  <title>
    Đăng nhập · Công Ty TNHH Phong Ngọc
  </title>

  <link
    rel="preconnect"
    href="https://fonts.googleapis.com"
  >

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
            bg: '#F5F6F8',
          },
        }
      }
    };
  </script>

  <!-- SweetAlert2 -->
  <script
    src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"
  ></script>

</head>


<body
  class="min-h-screen bg-brand-dark font-sans flex items-center justify-center p-4"
  style="background: radial-gradient(circle at 15% 20%, #2C6358 0%, #163832 55%, #101E1B 100%);"
>

  <div
    class="w-full max-w-[880px] bg-white rounded-xl shadow-2xl overflow-hidden grid md:grid-cols-2"
  >

    <!-- ================= LEFT PANEL ================= -->

    <div
      class="hidden md:flex flex-col justify-between p-10 bg-brand text-white"
    >

      <?php

      $shopLogo =
          \App\Models\Setting::get(
              'shop_logo',
              ''
          );

      $shopName =
          \App\Models\Setting::get(
              'shop_name',
              'Công Ty TNHH Phong Ngọc'
          );

      ?>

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


      <div>

        <h1
          class="font-display font-extrabold text-[26px] leading-tight mb-3"
        >
          <?= e($shopName) ?>
        </h1>

        <p
          class="text-white/70 text-[14px] leading-relaxed"
        >
          Theo dõi tồn kho theo thời gian thực, bán hàng nhanh tại quầy,
          và nắm rõ doanh thu – lợi nhuận mỗi ngày.
        </p>

      </div>


      <div class="text-white/50 text-[12px]">
        Công Ty TNHH Phong Ngọc
      </div>

    </div>


    <!-- ================= RIGHT PANEL ================= -->

    <div
      class="p-8 md:p-10 flex flex-col justify-center"
    >

      <h2
        class="font-display font-bold text-[22px] text-ink mb-1"
      >
        Đăng nhập
      </h2>


      <p
        class="text-muted text-[13px] mb-6"
      >
        Nhập thông tin tài khoản để tiếp tục
      </p>


      <form
        action="/login"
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
            Tên đăng nhập
          </label>

          <input
            type="text"
            name="username"
            required
            autofocus
            autocomplete="username"
            class="w-full h-11 px-3.5 rounded-md border border-line focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none text-[14px]"
            placeholder="admin"
          >

        </div>


        <!-- Password -->

        <div>

          <div
            class="flex items-center justify-between mb-1.5"
          >

            <label
              class="block text-[13px] font-medium text-ink"
            >
              Mật khẩu
            </label>

            <button
              type="button"
              id="btnForgotPassword"
              class="text-[12.5px] font-semibold text-accent hover:text-accent-hover hover:underline"
            >
              Quên mật khẩu?
            </button>

          </div>


          <input
            type="password"
            name="password"
            required
            autocomplete="current-password"
            class="w-full h-11 px-3.5 rounded-md border border-line focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none text-[14px]"
            placeholder="••••••••"
          >

        </div>


        <!-- Remember -->

        <label
          class="flex items-center gap-2 text-[13px] text-muted"
        >

          <input
            type="checkbox"
            name="remember"
            class="rounded border-line text-accent focus:ring-accent/30"
          >

          Ghi nhớ đăng nhập

        </label>


        <!-- Submit -->

        <button
          type="submit"
          class="w-full h-11 rounded-md bg-accent hover:bg-accent-hover text-white font-semibold text-[14px] transition-colors"
        >
          Đăng nhập
        </button>

      </form>


      <!-- Register -->

      <div
        class="mt-5 text-center text-[13px] text-muted"
      >

        Chưa có tài khoản?

        <a
          href="/register"
          class="font-semibold text-accent hover:text-accent-hover hover:underline"
        >
          Đăng ký
        </a>

      </div>


      <!-- Note -->

      <div
        class="mt-4 p-3.5 rounded-md bg-bg border border-line text-[12.5px] text-muted leading-relaxed"
      >

        <span class="font-semibold text-ink">
          Lưu ý:
        </span>

        <br>

        Khách có thể xem sản phẩm mà không cần tài khoản.
        Bạn chỉ cần đăng ký tài khoản khi muốn mua hoặc đặt hàng.

      </div>

    </div>

  </div>


<script>

  const csrfToken =
    <?= json_encode(
      $csrfToken,
      JSON_UNESCAPED_UNICODE
      | JSON_UNESCAPED_SLASHES
    ) ?>;


  /**
   * Gửi yêu cầu tạo OTP reset mật khẩu.
   */
  async function requestPasswordReset(
    email
  ) {

    const response =
      await fetch(
        '/api/auth/forgot-password',
        {
          method: 'POST',

          credentials: 'same-origin',

          headers: {
            'Content-Type':
              'application/json',

            'Accept':
              'application/json',

            'X-CSRF-TOKEN':
              csrfToken,

            'X-Requested-With':
              'XMLHttpRequest'
          },

          body:
            JSON.stringify({
              email:
                email,

              _csrf:
                csrfToken
            })
        }
      );


    let data =
      null;


    try {

      data =
        await response.json();

    } catch (error) {

      data =
        null;
    }


    if (
      !response.ok
      || !data
      || data.success === false
    ) {

      throw new Error(
        data?.message
        || data?.error
        || 'Không thể gửi mã OTP. Vui lòng thử lại.'
      );
    }


    return data;
  }


  /**
   * Quên mật khẩu.
   *
   * Flow:
   *
   * Email
   * -> /api/auth/forgot-password
   * -> backend gửi OTP
   * -> /reset-password
   */
  document
    .getElementById(
      'btnForgotPassword'
    )
    ?.addEventListener(
      'click',
      async () => {

        const result =
          await Swal.fire({

            title:
              'Quên mật khẩu?',

            text:
              'Nhập email đã đăng ký để nhận mã OTP 6 số.',

            input:
              'email',

            inputLabel:
              'Email tài khoản',

            inputPlaceholder:
              'you@example.com',

            inputAttributes: {
              autocomplete:
                'email',

              autocapitalize:
                'off'
            },

            showCancelButton:
              true,

            confirmButtonText:
              'Gửi mã OTP',

            cancelButtonText:
              'Hủy',

            confirmButtonColor:
              '#C2571B',

            showLoaderOnConfirm:
              true,

            allowOutsideClick:
              () => !Swal.isLoading(),

            inputValidator:
              (value) => {

                if (!value) {

                  return 'Vui lòng nhập email.';
                }


                const email =
                  String(
                    value
                  ).trim();


                if (
                  !/^[^\s@]+@[^\s@]+\.[^\s@]+$/
                    .test(
                      email
                    )
                ) {

                  return 'Email không hợp lệ.';
                }


                return undefined;
              },


            preConfirm:
              async (email) => {

                try {

                  await requestPasswordReset(
                    String(
                      email
                    ).trim()
                  );

                  return true;

                } catch (error) {

                  Swal.showValidationMessage(
                    error?.message
                    || 'Không thể gửi mã OTP.'
                  );

                  return false;
                }
              }

          });


        if (
          !result.isConfirmed
        ) {
          return;
        }


        /*
         * Backend đã tạo yêu cầu OTP và gửi email.
         *
         * Chuyển sang trang nhập OTP.
         */
        await Swal.fire({

          icon:
            'success',

          title:
            'Đã gửi mã OTP',

          text:
            'Mã OTP đã được gửi đến email của bạn. Mã có hiệu lực trong 5 phút.',

          confirmButtonText:
            'Nhập mã OTP',

          confirmButtonColor:
            '#1F4B43'
        });


        window.location.href =
          '/reset-password';
      }
    );


  /*
   * Flash error.
   */
  <?php foreach (($flash['error'] ?? []) as $msg): ?>

    window.addEventListener(
      'DOMContentLoaded',
      () => {

        Swal.fire({

          icon:
            'error',

          title:
            <?= json_encode(
              $msg,
              JSON_UNESCAPED_UNICODE
              | JSON_UNESCAPED_SLASHES
            ) ?>

        });

      }
    );

  <?php endforeach; ?>

</script>


</body>
</html>