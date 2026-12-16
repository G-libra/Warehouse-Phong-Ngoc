<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Models\Customer;
use App\Models\User;

final class AccountController
{
    /**
     * GET /account
     */
    public function indexPage(Request $request): void
    {
        $userId = (int) Auth::id();

        $user = User::find($userId);

        if (!$user) {
            Response::redirect('/login');
            return;
        }

        unset($user['password_hash']);

        $customer = null;

        if (($user['role'] ?? '') === 'customer') {
            $customer = Customer::findByUserId($userId);
        }

        Response::view('account/index', [
            'pageTitle'  => 'Tài khoản',
            'activeMenu' => 'account',
            'user'       => $user,
            'customer'   => $customer,
        ]);
    }

    /**
     * GET /api/account
     */
    public function apiShow(Request $request): void
    {
        $userId = (int) Auth::id();

        $user = User::find($userId);

        if (!$user) {
            Response::notFound(
                'Không tìm thấy tài khoản.'
            );
            return;
        }

        unset($user['password_hash']);

        $customer = null;

        if (($user['role'] ?? '') === 'customer') {
            $customer = Customer::findByUserId($userId);
        }

        Response::ok([
            'user' => $user,
            'customer' => $customer,
        ]);
    }

    /**
     * PUT /api/account
     *
     * Cập nhật thông tin cá nhân.
     *
     * Không cho client thay đổi:
     * - username
     * - role
     * - status
     */
    public function apiUpdate(Request $request): void
    {
        $validator = Validator::make(
            $request->all(),
            [
                'full_name' =>
                    'required|string|max:120',

                'email' =>
                    'nullable|email|max:120',

                'phone' =>
                    'nullable|string|max:30',
            ]
        );

        if ($validator->fails()) {
            Response::validationError(
                $validator->errors()
            );
            return;
        }

        $data = $validator->validated();

        $data['full_name'] = trim(
            (string) $data['full_name']
        );

        $data['email'] = isset($data['email'])
            ? trim((string) $data['email'])
            : null;

        $data['phone'] = isset($data['phone'])
            ? trim((string) $data['phone'])
            : null;

        if ($data['email'] === '') {
            $data['email'] = null;
        }

        if ($data['phone'] === '') {
            $data['phone'] = null;
        }

        $userId = (int) Auth::id();

        if ($userId <= 0) {
            Response::fail(
                'Phiên đăng nhập không hợp lệ.',
                401
            );
            return;
        }

        $existing = User::find($userId);

        if (!$existing) {
            Response::notFound(
                'Không tìm thấy tài khoản.'
            );
            return;
        }

        try {
            Database::transaction(
                function () use (
                    $userId,
                    $existing,
                    $data
                ): void {
                    User::update(
                        $userId,
                        [
                            'full_name' => $data['full_name'],
                            'email'     => $data['email'],
                            'phone'     => $data['phone'],
                        ]
                    );

                    /*
                     * Customer có 2 nơi lưu thông tin:
                     * users + customers.
                     * Phải giữ chúng đồng bộ.
                     */
                    if (($existing['role'] ?? '') !== 'customer') {
                        return;
                    }

                    $customer =
                        Customer::findByUserId($userId);

                    if (!$customer) {
                        Customer::createForUser(
                            $userId,
                            [
                                'full_name' =>
                                    $data['full_name'],

                                'email' =>
                                    $data['email'],

                                'phone' =>
                                    $data['phone'],
                            ]
                        );

                        return;
                    }

                    Customer::update(
                        (int) $customer['id'],
                        [
                            'name' =>
                                $data['full_name'],

                            'phone' =>
                                $data['phone'],

                            'email' =>
                                $data['email'],

                            'address' =>
                                $customer['address'] ?? null,
                        ]
                    );
                }
            );
        } catch (\Throwable $e) {
            Response::fail(
                'Không thể cập nhật thông tin tài khoản: '
                . $e->getMessage(),
                422
            );
            return;
        }

        $user = User::find($userId);

        if (!$user) {
            Response::fail(
                'Không thể đọc lại thông tin tài khoản.',
                500
            );
            return;
        }

        unset($user['password_hash']);

        Response::ok(
            $user,
            'Đã cập nhật thông tin tài khoản'
        );
    }

    /**
     * PUT /api/account/password
     *
     * Đổi mật khẩu cá nhân.
     */
    public function apiChangePassword(
        Request $request
    ): void {
        $validator = Validator::make(
            $request->all(),
            [
                'current_password' =>
                    'required|string',

                'new_password' =>
                    'required|string|min:6',

                'password_confirmation' =>
                    'required|string',
            ]
        );

        if ($validator->fails()) {
            Response::validationError(
                $validator->errors()
            );
            return;
        }

        $data = $validator->validated();

        if (
            $data['new_password']
            !== $data['password_confirmation']
        ) {
            Response::validationError([
                'password_confirmation' => [
                    'Mật khẩu xác nhận không trùng khớp.',
                ],
            ]);
            return;
        }

        $userId = (int) Auth::id();

        if ($userId <= 0) {
            Response::fail(
                'Phiên đăng nhập không hợp lệ.',
                401
            );
            return;
        }

        $user = User::find($userId);

        if (!$user) {
            Response::notFound(
                'Không tìm thấy tài khoản.'
            );
            return;
        }

        if (
            !password_verify(
                $data['current_password'],
                $user['password_hash']
            )
        ) {
            Response::validationError([
                'current_password' => [
                    'Mật khẩu hiện tại không đúng.',
                ],
            ]);
            return;
        }

        if (
            password_verify(
                $data['new_password'],
                $user['password_hash']
            )
        ) {
            Response::validationError([
                'new_password' => [
                    'Mật khẩu mới phải khác mật khẩu hiện tại.',
                ],
            ]);
            return;
        }

        $updated = User::update(
            $userId,
            [
                'password' =>
                    $data['new_password'],
            ]
        );

        if (!$updated) {
            Response::fail(
                'Không thể cập nhật mật khẩu.',
                500
            );
            return;
        }

        Response::ok(
            null,
            'Đã đổi mật khẩu thành công'
        );
    }
}