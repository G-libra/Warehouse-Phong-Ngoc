<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Config;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Helpers\Mailer;
use App\Models\Customer;
use App\Models\User;

final class AuthController
{
    public function loginPage(Request $request): void
    {
        if (Auth::check()) {
            Response::redirect('/');
            return;
        }

        Response::view(
            'auth/login',
            [
                'pageTitle' => 'Đăng nhập',
            ],
            layout: null
        );
    }

    public function registerPage(Request $request): void
    {
        if (Auth::check()) {
            Response::redirect('/');
            return;
        }

        Response::view(
            'auth/register',
            [
                'pageTitle' => 'Đăng ký tài khoản',
            ],
            layout: null
        );
    }

    /**
     * GET /reset-password
     *
     * Trang này có 3 trạng thái:
     *
     * - otp: đang chờ người dùng nhập OTP.
     * - password: OTP đã đúng, cho phép nhập mật khẩu mới.
     * - idle: chưa có yêu cầu reset đang hoạt động.
     */
    public function resetPasswordPage(Request $request): void
    {
        if (Auth::check()) {
            Response::redirect('/');
            return;
        }

        $this->ensureSession();

        $stage = 'idle';

        $pendingResetId = (int) Session::get(
            'password_reset_pending_id',
            0
        );

        $verifiedResetId = (int) Session::get(
            'password_reset_verified_id',
            0
        );

        /*
         * Nếu đang chờ OTP, kiểm tra record còn hiệu lực.
         */
        if ($pendingResetId > 0) {
            $pendingReset = User::findValidPasswordResetOtp(
                $pendingResetId
            );

            $pendingUserId = (int) Session::get(
                'password_reset_pending_user_id',
                0
            );

            if (
                $pendingReset !== null
                && $pendingUserId > 0
                && (int) $pendingReset['user_id'] === $pendingUserId
            ) {
                $stage = 'otp';
            } else {
                Session::remove(
                    'password_reset_pending_id'
                );

                Session::remove(
                    'password_reset_pending_user_id'
                );

                $pendingResetId = 0;
            }
        }

        /*
         * Nếu OTP đã được xác thực, kiểm tra reset record
         * vẫn còn hiệu lực trước khi cho nhập mật khẩu mới.
         */
        if ($verifiedResetId > 0) {
            $verifiedReset = User::findValidPasswordResetById(
                $verifiedResetId
            );

            $verifiedUserId = (int) Session::get(
                'password_reset_verified_user_id',
                0
            );

            if (
                $verifiedReset !== null
                && $verifiedUserId > 0
                && (int) $verifiedReset['user_id'] === $verifiedUserId
            ) {
                $stage = 'password';
            } else {
                Session::remove(
                    'password_reset_verified_id'
                );

                Session::remove(
                    'password_reset_verified_user_id'
                );

                Session::remove(
                    'password_reset_verified_at'
                );

                $verifiedResetId = 0;
            }
        }

        Response::view(
            'auth/reset-password',
            [
                'pageTitle' => 'Đặt lại mật khẩu',
                'stage' => $stage,
                'pendingResetId' => $pendingResetId,
                'verifiedResetId' => $verifiedResetId,
            ],
            layout: null
        );
    }

    public function login(Request $request): void
    {
        /*
         * Phải mở session trước khi kiểm tra CSRF.
         */
        $this->ensureSession();

        if (
            !Csrf::verify(
                (string) $request->input('_csrf')
            )
        ) {
            $this->fail(
                $request,
                'Yêu cầu không hợp lệ (CSRF). Vui lòng tải lại trang.'
            );
            return;
        }

        $v = Validator::make(
            $request->all(),
            [
                'username' => 'required|string',
                'password' => 'required|string',
            ]
        );

        if ($v->fails()) {
            $this->fail(
                $request,
                'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.'
            );
            return;
        }

        $data = $v->validated();

        $user = Auth::attempt(
            $data['username'],
            $data['password']
        );

        if (!$user) {
            $this->fail(
                $request,
                'Tên đăng nhập hoặc mật khẩu không đúng.'
            );
            return;
        }

        $token = Auth::issueTokenFor($user);

        $config = Config::all();

        setcookie(
            $config['auth']['cookie_name'],
            $token,
            [
                'expires' => time()
                    + $config['auth']['jwt_ttl'],
                'path' => '/',
                'httponly' => true,
                'secure' => $config['auth']['cookie_secure'],
                'samesite' => 'Lax',
            ]
        );

        if ($request->isAjax()) {
            Response::ok(
                [
                    'user' => $user,
                ],
                'Đăng nhập thành công'
            );
            return;
        }

        if (
            ($user['role'] ?? '') === 'customer'
        ) {
            Response::redirect('/');
            return;
        }

        if (
            ($user['role'] ?? '') === 'viewer'
        ) {
            Response::redirect('/products');
            return;
        }

        Response::redirect('/');
    }

    public function register(Request $request): void
    {
        /*
         * Phải mở session trước khi kiểm tra CSRF.
         */
        $this->ensureSession();

        if (
            !Csrf::verify(
                (string) $request->input('_csrf')
            )
        ) {
            $this->registerFail(
                $request,
                'Yêu cầu không hợp lệ (CSRF). Vui lòng tải lại trang.'
            );
            return;
        }

        $v = Validator::make(
            $request->all(),
            [
                'username' => 'required|string|max:50',
                'password' => 'required|string|min:6',
                'password_confirmation' => 'required|string',
                'full_name' => 'required|string|max:120',
                'email' => 'required|email',
                'phone' => 'nullable|string|max:30',
                'role' => 'required|in:customer,cashier',
            ]
        );

        if ($v->fails()) {
            $errors = $v->errors();

            if ($request->isAjax()) {
                Response::validationError($errors);
                return;
            }

            Session::flash(
                'error',
                implode(
                    "\n",
                    array_values($errors)[0]
                        ?? ['Dữ liệu không hợp lệ.']
                )
            );

            Response::redirect('/register');
            return;
        }

        $data = $v->validated();

        if (
            $data['password']
            !== $data['password_confirmation']
        ) {
            $this->registerFail(
                $request,
                'Mật khẩu xác nhận không trùng khớp.'
            );
            return;
        }

        $data['username'] = trim(
            (string) $data['username']
        );

        $data['full_name'] = trim(
            (string) $data['full_name']
        );

        $data['email'] = strtolower(
            trim(
                (string) $data['email']
            )
        );

        $data['phone'] = trim(
            (string) (
                $data['phone'] ?? ''
            )
        );

        if ($data['phone'] === '') {
            $data['phone'] = null;
        }

        if (
            User::usernameExists(
                $data['username']
            )
        ) {
            $this->registerFail(
                $request,
                'Tên đăng nhập đã tồn tại. Vui lòng chọn tên khác.'
            );
            return;
        }

        /*
         * Không bao giờ lấy status từ request.
         *
         * Customer:
         *   active ngay.
         *
         * Cashier:
         *   inactive, chờ Admin phê duyệt.
         */
        $data['status'] =
            $data['role'] === 'cashier'
                ? 'inactive'
                : 'active';

        unset(
            $data['password_confirmation']
        );

        /*
         * Đảm bảo users và customer profile
         * được tạo cùng nhau.
         */
        $userId = Database::transaction(
            function () use ($data): int {
                $userId = User::create($data);

                if (
                    $data['role'] === 'customer'
                ) {
                    Customer::createForUser(
                        $userId,
                        $data
                    );
                }

                return $userId;
            }
        );

        if (
            $data['role'] === 'cashier'
        ) {
            $message =
                'Đăng ký thành công. Tài khoản nhân viên '
                . 'đang chờ Admin phê duyệt.';
        } else {
            $message =
                'Đăng ký thành công. Bạn có thể đăng nhập '
                . 'để mua hàng và đặt đơn.';
        }

        if ($request->isAjax()) {
            Response::created(
                [
                    'id' => $userId,
                ],
                $message
            );
            return;
        }

        Session::flash(
            'success',
            $message
        );

        Response::redirect('/login');
    }

    /**
     * POST /api/auth/forgot-password
     *
     * Người dùng nhập email để nhận OTP 6 số.
     */
    public function forgotPassword(
        Request $request
    ): void {
        /*
         * QUAN TRỌNG:
         * Mở session TRƯỚC khi kiểm tra CSRF.
         */
        $this->ensureSession();

        if (
            !Csrf::verify(
                (string) $request->input('_csrf')
            )
        ) {
            $this->passwordResetFail(
                $request,
                'Yêu cầu không hợp lệ (CSRF). Vui lòng tải lại trang.',
                422
            );
            return;
        }

        $v = Validator::make(
            $request->all(),
            [
                'email' => 'required|email',
            ]
        );

        if ($v->fails()) {
            $errors = $v->errors();

            if ($request->isAjax()) {
                Response::validationError($errors);
                return;
            }

            Session::flash(
                'error',
                'Vui lòng nhập địa chỉ email hợp lệ.'
            );

            Response::redirect('/login');
            return;
        }

        $email = strtolower(
            trim(
                (string) (
                    $v->validated()['email']
                    ?? ''
                )
            )
        );

        $user = User::findByEmail($email);

        $successMessage =
            'Nếu email này được đăng ký trong hệ thống, '
            . 'chúng tôi sẽ gửi mã OTP để đặt lại mật khẩu.';

        if (!$user) {
            if ($request->isAjax()) {
                Response::ok(
                    null,
                    $successMessage
                );
                return;
            }

            Session::flash(
                'success',
                $successMessage
            );

            Response::redirect('/reset-password');
            return;
        }

        User::cleanupPasswordResetTokens();

        /*
         * Xóa toàn bộ trạng thái reset cũ.
         */
        Session::remove(
            'password_reset_pending_id'
        );

        Session::remove(
            'password_reset_pending_user_id'
        );

        Session::remove(
            'password_reset_verified_id'
        );

        Session::remove(
            'password_reset_verified_user_id'
        );

        Session::remove(
            'password_reset_verified_at'
        );

        $reset = null;

        try {
            /*
             * OTP có hiệu lực 5 phút.
             */
            $reset = User::createPasswordResetOtp(
                (int) $user['id'],
                5
            );

            /*
             * Gửi OTP qua email.
             */
            Mailer::sendPasswordResetOtpEmail(
                (string) $user['email'],
                (string) (
                    $user['full_name']
                    ?? $user['username']
                    ?? 'Khách hàng'
                ),
                (string) $reset['otp'],
                5
            );

            /*
             * Chỉ lưu reset_id vào session.
             * Không lưu OTP raw.
             */
            Session::set(
                'password_reset_pending_id',
                (int) $reset['reset_id']
            );

            Session::set(
                'password_reset_pending_user_id',
                (int) $user['id']
            );
        } catch (\Throwable $e) {
            error_log(
                '[PASSWORD RESET OTP] '
                . $e->getMessage()
            );

            if (
                is_array($reset)
                && isset($reset['reset_id'])
                && (int) $reset['reset_id'] > 0
            ) {
                User::consumePasswordResetToken(
                    (int) $reset['reset_id']
                );
            }

            $message =
                'Không thể gửi mã OTP đến email lúc này. '
                . 'Vui lòng kiểm tra cấu hình email hoặc thử lại sau.';

            if ($request->isAjax()) {
                Response::fail(
                    $message,
                    500
                );
                return;
            }

            Session::flash(
                'error',
                $message
            );

            Response::redirect('/login');
            return;
        }

        if ($request->isAjax()) {
            Response::ok(
                null,
                $successMessage
            );
            return;
        }

        Session::flash(
            'success',
            $successMessage
        );

        Response::redirect('/reset-password');
    }

    /**
     * POST /api/auth/verify-password-reset-otp
     */
    public function verifyPasswordResetOtp(
        Request $request
    ): void {
        /*
         * Mở session trước khi kiểm tra CSRF.
         */
        $this->ensureSession();

        if (
            !Csrf::verify(
                (string) $request->input('_csrf')
            )
        ) {
            $this->passwordResetFail(
                $request,
                'Yêu cầu không hợp lệ (CSRF). Vui lòng tải lại trang.',
                422
            );
            return;
        }

        $v = Validator::make(
            $request->all(),
            [
                'otp' => 'required|string',
            ]
        );

        if ($v->fails()) {
            if ($request->isAjax()) {
                Response::validationError(
                    $v->errors()
                );
                return;
            }

            $this->passwordResetFail(
                $request,
                'Vui lòng nhập mã OTP.',
                422
            );
            return;
        }

        $otp = trim(
            (string) (
                $v->validated()['otp']
                ?? ''
            )
        );

        if (
            !preg_match(
                '/^\d{6}$/',
                $otp
            )
        ) {
            $this->passwordResetFail(
                $request,
                'Mã OTP phải gồm đúng 6 chữ số.',
                422
            );
            return;
        }

        $resetId = (int) Session::get(
            'password_reset_pending_id',
            0
        );

        $pendingUserId = (int) Session::get(
            'password_reset_pending_user_id',
            0
        );

        if (
            $resetId <= 0
            || $pendingUserId <= 0
        ) {
            $this->passwordResetFail(
                $request,
                'Phiên xác thực OTP không tồn tại hoặc đã hết hạn. Vui lòng yêu cầu mã OTP mới.',
                422
            );
            return;
        }

        $reset = User::verifyPasswordResetOtp(
            $resetId,
            $otp
        );

        if ($reset === null) {
            $this->passwordResetFail(
                $request,
                'Mã OTP không đúng hoặc đã hết hạn.',
                422
            );
            return;
        }

        if (
            (int) $reset['user_id']
            !== $pendingUserId
        ) {
            $this->passwordResetFail(
                $request,
                'Yêu cầu đặt lại mật khẩu không hợp lệ.',
                422
            );
            return;
        }

        /*
         * OTP đúng.
         *
         * Chưa consume OTP tại đây.
         */
        Session::set(
            'password_reset_verified_id',
            $resetId
        );

        Session::set(
            'password_reset_verified_user_id',
            $pendingUserId
        );

        Session::set(
            'password_reset_verified_at',
            time()
        );

        Session::remove(
            'password_reset_pending_id'
        );

        Session::remove(
            'password_reset_pending_user_id'
        );

        if ($request->isAjax()) {
            Response::ok(
                [
                    'verified' => true,
                ],
                'Xác thực OTP thành công. Bạn có thể đặt mật khẩu mới.'
            );
            return;
        }

        Session::flash(
            'success',
            'Xác thực OTP thành công. Bạn có thể đặt mật khẩu mới.'
        );

        Response::redirect('/reset-password');
    }

    /**
     * POST /api/auth/reset-password
     */
    public function resetPassword(
        Request $request
    ): void {
        /*
         * Mở session trước khi kiểm tra CSRF.
         */
        $this->ensureSession();

        if (
            !Csrf::verify(
                (string) $request->input('_csrf')
            )
        ) {
            $this->passwordResetFail(
                $request,
                'Yêu cầu không hợp lệ (CSRF). Vui lòng tải lại trang.',
                422
            );
            return;
        }

        $v = Validator::make(
            $request->all(),
            [
                'password' => 'required|string|min:6',
                'password_confirmation' => 'required|string',
            ]
        );

        if ($v->fails()) {
            $errors = $v->errors();

            if ($request->isAjax()) {
                Response::validationError(
                    $errors
                );
                return;
            }

            $this->passwordResetFail(
                $request,
                'Vui lòng nhập đầy đủ thông tin đặt lại mật khẩu.',
                422
            );
            return;
        }

        $data = $v->validated();

        if (
            $data['password']
            !== $data['password_confirmation']
        ) {
            $this->passwordResetFail(
                $request,
                'Mật khẩu xác nhận không trùng khớp.',
                422
            );
            return;
        }

        $verifiedResetId = (int) Session::get(
            'password_reset_verified_id',
            0
        );

        $verifiedUserId = (int) Session::get(
            'password_reset_verified_user_id',
            0
        );

        $verifiedAt = (int) Session::get(
            'password_reset_verified_at',
            0
        );

        if (
            $verifiedResetId <= 0
            || $verifiedUserId <= 0
            || $verifiedAt <= 0
        ) {
            $this->passwordResetFail(
                $request,
                'Bạn chưa xác thực OTP. Vui lòng yêu cầu và xác thực mã OTP trước.',
                422
            );
            return;
        }

        /*
         * Session verified chỉ tồn tại tối đa 5 phút.
         */
        if (
            (time() - $verifiedAt)
            > (5 * 60)
        ) {
            $this->clearPasswordResetSession();

            $this->passwordResetFail(
                $request,
                'Phiên xác thực OTP đã hết hạn. Vui lòng yêu cầu mã OTP mới.',
                422
            );
            return;
        }

        $reset = User::findValidPasswordResetById(
            $verifiedResetId
        );

        if (
            $reset === null
            || (int) $reset['user_id']
                !== $verifiedUserId
        ) {
            $this->clearPasswordResetSession();

            $this->passwordResetFail(
                $request,
                'Mã OTP đã hết hạn hoặc không còn hiệu lực. Vui lòng yêu cầu mã OTP mới.',
                422
            );
            return;
        }

        /*
         * Đổi mật khẩu cho đúng user đã xác thực OTP.
         */
        $updated = User::updatePassword(
            $verifiedUserId,
            (string) $data['password']
        );

        if (!$updated) {
            $this->passwordResetFail(
                $request,
                'Không thể cập nhật mật khẩu. Vui lòng thử lại.',
                500
            );
            return;
        }

        /*
         * Consume OTP.
         */
        $consumed = User::consumePasswordResetToken(
            $verifiedResetId
        );

        if (!$consumed) {
            error_log(
                '[PASSWORD RESET OTP] '
                . 'Không thể consume reset record #'
                . $verifiedResetId
            );

            $this->clearPasswordResetSession();

            $this->passwordResetFail(
                $request,
                'Mật khẩu đã được cập nhật nhưng có lỗi khi hoàn tất yêu cầu. '
                . 'Vui lòng đăng nhập bằng mật khẩu mới.',
                500
            );
            return;
        }

        $this->clearPasswordResetSession();

        $message =
            'Đặt lại mật khẩu thành công. Bạn có thể đăng nhập bằng mật khẩu mới.';

        if ($request->isAjax()) {
            Response::ok(
                null,
                $message
            );
            return;
        }

        Session::flash(
            'success',
            $message
        );

        Response::redirect('/login');
    }

    public function logout(
        Request $request
    ): void {
        $config = Config::all();

        setcookie(
            $config['auth']['cookie_name'],
            '',
            [
                'expires' => time() - 3600,
                'path' => '/',
                'httponly' => true,
                'secure' => $config['auth']['cookie_secure'],
                'samesite' => 'Lax',
            ]
        );

        if ($request->isAjax()) {
            Response::ok(
                null,
                'Đã đăng xuất'
            );
            return;
        }

        Response::redirect('/');
    }

    public function me(
        Request $request
    ): void {
        Response::ok(
            [
                'user' => $request->user(),
            ]
        );
    }

    private function fail(
        Request $request,
        string $message
    ): void {
        if ($request->isAjax()) {
            Response::fail(
                $message,
                401
            );
            return;
        }

        Session::flash(
            'error',
            $message
        );

        Response::redirect('/login');
    }

    private function registerFail(
        Request $request,
        string $message
    ): void {
        if ($request->isAjax()) {
            Response::fail(
                $message,
                422
            );
            return;
        }

        Session::flash(
            'error',
            $message
        );

        Response::redirect('/register');
    }

    private function passwordResetFail(
        Request $request,
        string $message,
        int $status = 422
    ): void {
        if ($request->isAjax()) {
            Response::fail(
                $message,
                $status
            );
            return;
        }

        Session::flash(
            'error',
            $message
        );

        Response::redirect('/reset-password');
    }

    private function ensureSession(): void
    {
        Session::start();
    }

    private function clearPasswordResetSession(): void
    {
        Session::remove(
            'password_reset_pending_id'
        );

        Session::remove(
            'password_reset_pending_user_id'
        );

        Session::remove(
            'password_reset_verified_id'
        );

        Session::remove(
            'password_reset_verified_user_id'
        );

        Session::remove(
            'password_reset_verified_at'
        );
    }
}