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

final class UserController
{
    public function indexPage(Request $request): void
    {
        Response::view('users/index', [
            'pageTitle'  => 'Người dùng',
            'activeMenu' => 'users',
            'users'      => User::all(),
        ]);
    }

    public function createPage(Request $request): void
    {
        Response::view('users/create', [
            'pageTitle'  => 'Thêm người dùng',
            'activeMenu' => 'users',
        ]);
    }

    public function editPage(Request $request): void
    {
        $id = (int) $request->param('id');
        $user = User::find($id);

        if (!$user) {
            Response::redirect('/users');
            return;
        }

        unset($user['password_hash']);

        Response::view('users/edit', [
            'pageTitle'  => 'Sửa người dùng',
            'activeMenu' => 'users',
            'user'       => $user,
        ]);
    }

    public function apiIndex(Request $request): void
    {
        Response::ok(User::all());
    }

    public function apiStore(Request $request): void
    {
        $input = $request->all();

        $input['username'] = isset($input['username'])
            ? trim((string) $input['username'])
            : '';

        $input['full_name'] = isset($input['full_name'])
            ? trim((string) $input['full_name'])
            : '';

        $input['email'] = isset($input['email'])
            ? trim((string) $input['email'])
            : null;

        $input['phone'] = isset($input['phone'])
            ? trim((string) $input['phone'])
            : null;

        if ($input['email'] === '') {
            $input['email'] = null;
        }

        if ($input['phone'] === '') {
            $input['phone'] = null;
        }

        $v = Validator::make(
            $input,
            [
                'username'  => 'required|string|max:50',
                'password'  => 'required|string|min:6',
                'full_name' => 'required|string|max:120',
                'email'     => 'nullable|email',
                'phone'     => 'nullable|string|max:30',
                'role'      => 'required|in:admin,manager,cashier,viewer,customer',
                'status'    => 'nullable|in:active,inactive',
            ]
        );

        if ($v->fails()) {
            Response::validationError($v->errors());
            return;
        }

        $data = $this->normalizeUserData(
            $v->validated()
        );

        if (User::usernameExists($data['username'])) {
            Response::validationError([
                'username' => [
                    'Tên đăng nhập đã tồn tại.',
                ],
            ]);
            return;
        }

        try {
            $id = Database::transaction(
                function () use ($data): int {
                    $userId = User::create($data);

                    if ($data['role'] === 'customer') {
                        Customer::createForUser(
                            $userId,
                            [
                                'full_name' => $data['full_name'],
                                'email'     => $data['email'] ?? null,
                                'phone'     => $data['phone'] ?? null,
                            ]
                        );
                    }

                    return $userId;
                }
            );
        } catch (\Throwable $e) {
            Response::fail(
                'Không thể tạo người dùng: ' . $e->getMessage(),
                422
            );
            return;
        }

        $user = User::find($id);

        if (!$user) {
            Response::fail(
                'Không thể lấy lại dữ liệu người dùng vừa tạo.',
                500
            );
            return;
        }

        unset($user['password_hash']);

        Response::created(
            $user,
            'Đã tạo người dùng mới'
        );
    }

    public function apiUpdate(Request $request): void
    {
        $id = (int) $request->param('id');

        $existing = User::find($id);

        if (!$existing) {
            Response::notFound(
                'Không tìm thấy người dùng.'
            );
            return;
        }

        $v = Validator::make(
            $request->all(),
            [
                'full_name' => 'required|string|max:120',
                'email'     => 'nullable|email',
                'phone'     => 'nullable|string|max:30',
                'role'      => 'required|in:admin,manager,cashier,viewer,customer',
                'status'    => 'nullable|in:active,inactive',
                'password'  => 'nullable|string|min:6',
            ]
        );

        if ($v->fails()) {
            Response::validationError($v->errors());
            return;
        }

        $data = $this->normalizeUserData(
            $v->validated()
        );

        $currentUserId = (int) Auth::id();

        if (
            $id === $currentUserId
            && ($data['status'] ?? $existing['status']) !== 'active'
        ) {
            Response::fail(
                'Bạn không thể tự khóa tài khoản đang đăng nhập.'
            );
            return;
        }

        if (
            $existing['role'] === 'admin'
            && ($data['role'] ?? 'admin') !== 'admin'
            && User::countAdmins($id) === 0
        ) {
            Response::fail(
                'Không thể đổi vai trò: hệ thống cần ít nhất một quản trị viên (admin).'
            );
            return;
        }

        if (
            $existing['role'] === 'admin'
            && ($data['status'] ?? $existing['status']) !== 'active'
            && User::countAdmins($id, true) === 0
        ) {
            Response::fail(
                'Không thể khóa tài khoản admin cuối cùng đang hoạt động.'
            );
            return;
        }

        if (
            array_key_exists('password', $data)
            && $data['password'] === ''
        ) {
            unset($data['password']);
        }

        try {
            Database::transaction(
                function () use ($id, $data): void {
                    User::update($id, $data);

                    $role = $data['role'];

                    if ($role !== 'customer') {
                        return;
                    }

                    $customer = Customer::findByUserId($id);

                    $customerData = [
                        'name' =>
                            $data['full_name'] ?? '',

                        'email' =>
                            $data['email'] ?? null,

                        'phone' =>
                            $data['phone'] ?? null,
                    ];

                    if ($customer) {
                        Customer::update(
                            (int) $customer['id'],
                            $customerData
                        );

                        return;
                    }

                    Customer::createForUser(
                        $id,
                        [
                            'full_name' =>
                                $data['full_name'] ?? '',

                            'email' =>
                                $data['email'] ?? null,

                            'phone' =>
                                $data['phone'] ?? null,
                        ]
                    );
                }
            );
        } catch (\Throwable $e) {
            Response::fail(
                'Không thể cập nhật người dùng: ' . $e->getMessage(),
                422
            );
            return;
        }

        $user = User::find($id);

        if (!$user) {
            Response::fail(
                'Không thể đọc lại dữ liệu người dùng sau khi cập nhật.',
                500
            );
            return;
        }

        unset($user['password_hash']);

        Response::ok(
            $user,
            'Đã lưu thay đổi'
        );
    }

    public function apiDestroy(Request $request): void
    {
        $id = (int) $request->param('id');

        $user = User::find($id);

        if (!$user) {
            Response::notFound(
                'Không tìm thấy người dùng.'
            );
            return;
        }

        if ($id === (int) Auth::id()) {
            Response::fail(
                'Bạn không thể tự xóa tài khoản của chính mình.'
            );
            return;
        }

        if (
            $user['role'] === 'admin'
            && User::countAdmins($id) === 0
        ) {
            Response::fail(
                'Không thể xóa quản trị viên cuối cùng của hệ thống.'
            );
            return;
        }

        User::delete($id);

        Response::ok(
            null,
            'Đã xóa người dùng'
        );
    }

    private function normalizeUserData(array $data): array
    {
        foreach (
            ['username', 'full_name', 'email', 'phone']
            as $field
        ) {
            if (!array_key_exists($field, $data)) {
                continue;
            }

            if (is_string($data[$field])) {
                $data[$field] = trim($data[$field]);
            }
        }

        foreach (['email', 'phone'] as $field) {
            if (
                array_key_exists($field, $data)
                && $data[$field] === ''
            ) {
                $data[$field] = null;
            }
        }

        return $data;
    }
}