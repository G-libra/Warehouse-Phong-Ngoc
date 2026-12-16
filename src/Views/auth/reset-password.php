<?php

  declare(strict_types=1);

  use App\Core\Session;

  Session::start();

  /*
  * CSRF token dùng chung cho toàn bộ quy trình
  * đặt lại mật khẩu.
  *
  * Nếu session đã có token thì giữ nguyên.
  * Nếu chưa có thì tạo mới và lưu lại vào session.
  */
  $csrfToken = trim(
      (string) Session::get(
          '_csrf',
          ''
      )
  );

  if ($csrfToken === '') {

      $csrfToken =
          bin2hex(
              random_bytes(32)
          );

      Session::set(
          '_csrf',
          $csrfToken
      );
  }


  $pendingResetId =
      Session::get(
          'password_reset_pending_id'
      );

  $verifiedResetId =
      Session::get(
          'password_reset_verified_id'
      );


  $stage = 'idle';

  if ($verifiedResetId) {

      $stage = 'password';

  } elseif ($pendingResetId) {

      $stage = 'otp';
  }

?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Đặt lại mật khẩu</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

</head>


<body
    class="min-h-screen bg-gray-50 flex items-center justify-center px-4"
>


<main class="w-full max-w-md">


    <div
        class="bg-white rounded-2xl shadow-sm border border-gray-200 p-7"
    >


        <!-- ======================================================
             HEADER
        ======================================================= -->

        <div class="text-center mb-7">

            <div
                class="mx-auto mb-4 w-14 h-14 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 text-2xl"
            >
                🔐
            </div>

            <h1
                class="text-2xl font-bold text-gray-900"
            >
                Đặt lại mật khẩu
            </h1>

            <p
                class="mt-2 text-sm text-gray-500"
            >
                Xác thực OTP để tạo mật khẩu mới cho tài khoản của bạn.
            </p>

        </div>


        <!-- ======================================================
             OTP STAGE
        ======================================================= -->

        <section
            id="otpStage"
            class="<?= $stage === 'otp' ? '' : 'hidden' ?>"
        >

            <form
                id="otpForm"
                novalidate
            >

                <input
                    type="hidden"
                    id="otpCsrf"
                    name="_csrf"
                    value="<?= htmlspecialchars(
                        $csrfToken,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                >


                <label
                    for="otpInput"
                    class="block text-sm font-medium text-gray-700 mb-2"
                >
                    Mã OTP
                </label>


                <input
                    id="otpInput"
                    name="otp"
                    type="text"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    maxlength="6"
                    pattern="[0-9]{6}"
                    placeholder="- - - - - -"
                    class="w-full h-12 rounded-lg border border-gray-300 px-4 text-center text-xl tracking-[0.5em] focus:outline-none focus:ring-2 focus:ring-blue-500"
                >


                <p
                    class="mt-2 text-xs text-gray-500"
                >
                    Mã OTP có hiệu lực trong thời gian giới hạn.
                </p>


                <button
                    id="btnVerifyOtp"
                    type="button"
                    class="w-full mt-5 h-12 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold transition"
                >
                    Xác nhận OTP
                </button>

            </form>

        </section>


        <!-- ======================================================
             PASSWORD STAGE
        ======================================================= -->

        <section
            id="passwordStage"
            class="<?= $stage === 'password' ? '' : 'hidden' ?>"
        >


            <div
                class="mb-5 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700"
            >
                OTP đã được xác thực.
                Hãy nhập mật khẩu mới cho tài khoản.
            </div>


            <form
                id="passwordForm"
                novalidate
            >

                <input
                    type="hidden"
                    id="passwordCsrf"
                    name="_csrf"
                    value="<?= htmlspecialchars(
                        $csrfToken,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                >


                <label
                    for="newPassword"
                    class="block text-sm font-medium text-gray-700 mb-2"
                >
                    Mật khẩu mới
                </label>


                <input
                    id="newPassword"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                    minlength="8"
                    placeholder="Nhập mật khẩu mới"
                    class="w-full h-12 rounded-lg border border-gray-300 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >


                <label
                    for="confirmPassword"
                    class="block text-sm font-medium text-gray-700 mt-4 mb-2"
                >
                    Xác nhận mật khẩu mới
                </label>


                <input
                    id="confirmPassword"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    minlength="8"
                    placeholder="Nhập lại mật khẩu mới"
                    class="w-full h-12 rounded-lg border border-gray-300 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >


                <p
                    class="mt-2 text-xs text-gray-500"
                >
                    Mật khẩu nên có ít nhất 8 ký tự.
                </p>


                <button
                    id="btnResetPassword"
                    type="button"
                    class="w-full mt-5 h-12 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold transition"
                >
                    Đổi mật khẩu
                </button>

            </form>

        </section>


        <!-- ======================================================
             IDLE STAGE
        ======================================================= -->

        <section
            id="idleStage"
            class="<?= $stage === 'idle' ? '' : 'hidden' ?>"
        >

            <div class="text-center">

                <div
                    class="text-gray-400 text-4xl mb-4"
                >
                    ✉️
                </div>


                <h2
                    class="text-lg font-semibold text-gray-800"
                >
                    Chưa có yêu cầu đặt lại mật khẩu
                </h2>


                <p
                    class="mt-2 text-sm text-gray-500"
                >
                    Hãy quay lại trang đăng nhập và yêu cầu mã OTP mới.
                </p>


                <a
                    href="/login"
                    class="inline-flex items-center justify-center mt-5 w-full h-12 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold transition"
                >
                    Quay lại đăng nhập
                </a>

            </div>

        </section>


        <!-- ======================================================
             LOGIN LINK
        ======================================================= -->

        <div class="mt-6 text-center">

            <a
                href="/login"
                class="text-sm text-blue-600 hover:text-blue-700 hover:underline"
            >
                ← Quay lại đăng nhập
            </a>

        </div>

    </div>

</main>


<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const otpStage =
            document.getElementById(
                'otpStage'
            );

        const passwordStage =
            document.getElementById(
                'passwordStage'
            );

        const idleStage =
            document.getElementById(
                'idleStage'
            );

        const otpInput =
            document.getElementById(
                'otpInput'
            );

        const btnVerifyOtp =
            document.getElementById(
                'btnVerifyOtp'
            );

        const btnResetPassword =
            document.getElementById(
                'btnResetPassword'
            );

        const newPassword =
            document.getElementById(
                'newPassword'
            );

        const confirmPassword =
            document.getElementById(
                'confirmPassword'
            );


        /*
         * ======================================================
         * STAGE HELPERS
         * ======================================================
         */

        function showOtpStage() {

            otpStage?.classList.remove(
                'hidden'
            );

            passwordStage?.classList.add(
                'hidden'
            );

            idleStage?.classList.add(
                'hidden'
            );
        }


        function showPasswordStage() {

            otpStage?.classList.add(
                'hidden'
            );

            passwordStage?.classList.remove(
                'hidden'
            );

            idleStage?.classList.add(
                'hidden'
            );

            setTimeout(
                function () {

                    newPassword?.focus();

                },
                50
            );
        }


        function showIdleStage() {

            otpStage?.classList.add(
                'hidden'
            );

            passwordStage?.classList.add(
                'hidden'
            );

            idleStage?.classList.remove(
                'hidden'
            );
        }


        /*
         * ======================================================
         * CSRF
         * ======================================================
         *
         * Cả hai input đều chứa cùng một token.
         *
         * Không lấy token mới ở client.
         * ======================================================
         */

        function getCsrf() {

            const otpToken =
                document.getElementById(
                    'otpCsrf'
                )?.value.trim() || '';

            if (otpToken !== '') {
                return otpToken;
            }

            return (
                document.getElementById(
                    'passwordCsrf'
                )?.value.trim() || ''
            );
        }


        /*
         * ======================================================
         * RESPONSE
         * ======================================================
         */

        async function parseResponse(
            response
        ) {

            let json = null;

            try {

                json =
                    await response.json();

            } catch (error) {

                throw new Error(
                    'Máy chủ trả về dữ liệu không hợp lệ.'
                );
            }


            if (
                !response.ok
                || !json?.success
            ) {

                throw new Error(
                    json?.message
                    || `Yêu cầu thất bại (HTTP ${response.status}).`
                );
            }


            return json;
        }


        /*
         * ======================================================
         * VERIFY OTP
         * ======================================================
         */

        btnVerifyOtp?.addEventListener(
            'click',
            async function () {

                const otp =
                    otpInput?.value.trim() || '';


                if (!/^\d{6}$/.test(otp)) {

                    await Swal.fire({

                        icon: 'warning',

                        title:
                            'Mã OTP không hợp lệ',

                        text:
                            'Vui lòng nhập đúng 6 chữ số.',

                        confirmButtonText:
                            'Đã hiểu',

                    });

                    otpInput?.focus();

                    return;
                }


                const csrf =
                    getCsrf();


                /*
                 * Chỉ báo lỗi này nếu thật sự
                 * không có token trong HTML.
                 */

                if (!csrf) {

                    console.error(
                        '[RESET PASSWORD] CSRF token is empty.'
                    );

                    await Swal.fire({

                        icon: 'error',

                        title:
                            'Không tìm thấy mã bảo mật',

                        text:
                            'Vui lòng tải lại trang /reset-password.',

                        confirmButtonText:
                            'Đã hiểu',

                    });

                    return;
                }


                btnVerifyOtp.disabled =
                    true;

                btnVerifyOtp.textContent =
                    'Đang xác thực...';


                try {

                    const response =
                        await fetch(
                            '/api/auth/verify-password-reset-otp',
                            {

                                method:
                                    'POST',

                                credentials:
                                    'same-origin',

                                headers: {

                                    'Content-Type':
                                        'application/json',

                                    'X-CSRF-TOKEN':
                                        csrf,

                                    'X-Requested-With':
                                        'XMLHttpRequest',

                                },

                                body:
                                    JSON.stringify({

                                        otp:
                                            otp,

                                        _csrf:
                                            csrf,

                                    }),

                            }
                        );


                    const result =
                        await parseResponse(
                            response
                        );


                    if (
                        result?.data?.verified
                        === true
                    ) {

                        showPasswordStage();


                        await Swal.fire({

                            icon: 'success',

                            title:
                                'Xác thực OTP thành công',

                            text:
                                'Bây giờ hãy nhập mật khẩu mới cho tài khoản.',

                            confirmButtonText:
                                'Tiếp tục',

                        });

                    } else {

                        throw new Error(
                            'Không xác thực được mã OTP.'
                        );
                    }


                } catch (error) {

                    console.error(
                        '[RESET PASSWORD] OTP:',
                        error
                    );


                    await Swal.fire({

                        icon: 'error',

                        title:
                            'Không thể xác thực OTP',

                        text:
                            error?.message
                            || 'Mã OTP không hợp lệ hoặc đã hết hạn.',

                        confirmButtonText:
                            'Đã hiểu',

                    });

                } finally {

                    btnVerifyOtp.disabled =
                        false;

                    btnVerifyOtp.textContent =
                        'Xác nhận OTP';
                }
            }
        );


        /*
         * ======================================================
         * RESET PASSWORD
         * ======================================================
         */

        btnResetPassword?.addEventListener(
            'click',
            async function () {

                const password =
                    newPassword?.value || '';

                const confirmation =
                    confirmPassword?.value || '';


                if (
                    password.length < 8
                ) {

                    await Swal.fire({

                        icon:
                            'warning',

                        title:
                            'Mật khẩu chưa hợp lệ',

                        text:
                            'Mật khẩu mới phải có ít nhất 8 ký tự.',

                        confirmButtonText:
                            'Đã hiểu',

                    });

                    newPassword?.focus();

                    return;
                }


                if (
                    password !==
                    confirmation
                ) {

                    await Swal.fire({

                        icon:
                            'warning',

                        title:
                            'Mật khẩu xác nhận không khớp',

                        text:
                            'Vui lòng nhập lại hai mật khẩu giống nhau.',

                        confirmButtonText:
                            'Đã hiểu',

                    });

                    confirmPassword?.focus();

                    return;
                }


                const csrf =
                    getCsrf();


                if (!csrf) {

                    await Swal.fire({

                        icon:
                            'error',

                        title:
                            'Không tìm thấy mã bảo mật',

                        text:
                            'Vui lòng tải lại trang và thực hiện lại quy trình.',

                        confirmButtonText:
                            'Đã hiểu',

                    });

                    return;
                }


                btnResetPassword.disabled =
                    true;

                btnResetPassword.textContent =
                    'Đang đổi mật khẩu...';


                try {

                    const response =
                        await fetch(
                            '/api/auth/reset-password',
                            {

                                method:
                                    'POST',

                                credentials:
                                    'same-origin',

                                headers: {

                                    'Content-Type':
                                        'application/json',

                                    'X-CSRF-TOKEN':
                                        csrf,

                                    'X-Requested-With':
                                        'XMLHttpRequest',

                                },

                                body:
                                    JSON.stringify({

                                        password:
                                            password,

                                        password_confirmation:
                                            confirmation,

                                        _csrf:
                                            csrf,

                                    }),

                            }
                        );


                    const result =
                        await parseResponse(
                            response
                        );


                    await Swal.fire({

                        icon:
                            'success',

                        title:
                            'Đổi mật khẩu thành công',

                        text:
                            'Mật khẩu của tài khoản đã được cập nhật. Bạn có thể đăng nhập bằng mật khẩu mới.',

                        confirmButtonText:
                            'Đăng nhập',

                    });


                    window.location.href =
                        '/login';


                } catch (error) {

                    console.error(
                        '[RESET PASSWORD] Password:',
                        error
                    );


                    await Swal.fire({

                        icon:
                            'error',

                        title:
                            'Không thể đổi mật khẩu',

                        text:
                            error?.message
                            || 'Đã xảy ra lỗi khi cập nhật mật khẩu.',

                        confirmButtonText:
                            'Đã hiểu',

                    });

                } finally {

                    btnResetPassword.disabled =
                        false;

                    btnResetPassword.textContent =
                        'Đổi mật khẩu';
                }
            }
        );


        /*
         * ======================================================
         * OTP INPUT
         * ======================================================
         */

        otpInput?.addEventListener(
            'input',
            function () {

                this.value =
                    this.value
                        .replace(
                            /\D/g,
                            ''
                        )
                        .slice(
                            0,
                            6
                        );
            }
        );


        otpInput?.addEventListener(
            'keydown',
            function (event) {

                if (
                    event.key === 'Enter'
                    && !btnVerifyOtp?.disabled
                ) {

                    event.preventDefault();

                    btnVerifyOtp?.click();
                }
            }
        );


        confirmPassword?.addEventListener(
            'keydown',
            function (event) {

                if (
                    event.key === 'Enter'
                    && !btnResetPassword?.disabled
                ) {

                    event.preventDefault();

                    btnResetPassword?.click();
                }
            }
        );


        /*
         * ======================================================
         * INITIAL STAGE
         * ======================================================
         */

        <?php if ($stage === 'otp'): ?>

            showOtpStage();

            setTimeout(
                function () {

                    otpInput?.focus();

                },
                50
            );

        <?php elseif ($stage === 'password'): ?>

            showPasswordStage();

        <?php else: ?>

            showIdleStage();

        <?php endif; ?>

    }
);

</script>


</body>

</html>