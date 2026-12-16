<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Models\Customer;
use App\Models\Order;

final class OrderController
{
    public function indexPage(Request $request): void
    {
        $filters = $this->scopedFilters($request);

        $page = max(
            1,
            (int) $request->query(
                'page',
                1
            )
        );

        Response::view(
            'orders/index',
            [
                'pageTitle'  => 'Đơn hàng',
                'activeMenu' => 'orders',
                'result'     => Order::paginate(
                    $filters,
                    $page,
                    20
                ),
                'customers'  => Customer::all(),
                'filters'    => $filters,
            ]
        );
    }

    public function detailPage(
        Request $request
    ): void {
        $order = Order::find(
            (int) $request->param('id')
        );

        if (
            !$order
            || !$this->canView($order)
        ) {
            Response::redirect('/orders');
            return;
        }

        Response::view(
            'orders/detail',
            [
                'pageTitle' =>
                    'Đơn hàng ' . $order['code'],

                'activeMenu' =>
                    'orders',

                'order' =>
                    $order,
            ]
        );
    }

    public function apiIndex(
        Request $request
    ): void {
        $filters =
            $this->scopedFilters($request);

        $page =
            max(
                1,
                (int) $request->query(
                    'page',
                    1
                )
            );

        $perPage =
            min(
                500,
                max(
                    1,
                    (int) $request->query(
                        'per_page',
                        20
                    )
                )
            );

        Response::ok(
            Order::paginate(
                $filters,
                $page,
                $perPage
            )
        );
    }

    public function apiShow(
        Request $request
    ): void {
        $order = Order::find(
            (int) $request->param('id')
        );

        if (
            !$order
            || !$this->canView($order)
        ) {
            Response::notFound(
                'Không tìm thấy đơn hàng.'
            );

            return;
        }

        Response::ok($order);
    }

    /**
     * Xác nhận thanh toán / hoàn thành đơn.
     *
     * Chỉ admin, manager, cashier.
     */
    public function apiConfirmPayment(
        Request $request
    ): void {
        $id =
            (int) $request->param('id');

        if ($id <= 0) {
            Response::fail(
                'Mã đơn hàng không hợp lệ.'
            );

            return;
        }

        try {
            $order =
                Order::confirmPayment(
                    $id,
                    (int) Auth::id()
                );
        } catch (\RuntimeException $e) {
            Response::fail(
                $e->getMessage()
            );

            return;
        }

        Response::ok(
            $order,
            'Đã xác nhận thanh toán - đơn '
            . $order['code']
        );
    }

    public function apiCancel(
        Request $request
    ): void {
        $id =
            (int) $request->param('id');

        $order =
            Order::find($id);

        if (!$order) {
            Response::notFound(
                'Không tìm thấy đơn hàng.'
            );

            return;
        }

        if (!$this->canView($order)) {
            Response::fail(
                'Bạn không có quyền hủy đơn hàng này.'
            );

            return;
        }

        if (
            $order['status'] !== 'pending'
        ) {
            Response::fail(
                'Chỉ có thể hủy đơn hàng đang ở trạng thái chờ xử lý.'
            );

            return;
        }

        Order::cancel($id);

        Response::ok(
            null,
            'Đã hủy đơn hàng'
        );
    }

    public function apiRefund(
        Request $request
    ): void {
        $id =
            (int) $request->param('id');

        $order =
            Order::find($id);

        if (!$order) {
            Response::notFound(
                'Không tìm thấy đơn hàng.'
            );

            return;
        }

        if (!$this->canView($order)) {
            Response::fail(
                'Bạn không có quyền hoàn trả đơn hàng này.'
            );

            return;
        }

        try {
            Order::refund(
                $id,
                (int) Auth::id()
            );
        } catch (\RuntimeException $e) {
            Response::fail(
                $e->getMessage()
            );

            return;
        }

        Response::ok(
            null,
            'Đã hoàn trả đơn hàng và cập nhật lại tồn kho'
        );
    }

    /**
     * Phạm vi đơn hàng theo tài khoản:
     *
     * - admin/manager/cashier: xem toàn bộ đơn
     * - customer: chỉ xem đơn thuộc customer profile của mình
     */
    private function scopedFilters(
        Request $request
    ): array {
        $filters = [
            'from' =>
                $request->query('from'),

            'to' =>
                $request->query('to'),

            'status' =>
                $request->query('status'),

            'customer_id' =>
                $request->query('customer_id'),
        ];

        /*
         * Admin / manager / cashier:
         * Không giới hạn user_id.
         *
         * Điều này đặc biệt quan trọng đối với
         * đơn khách hàng đặt online vì các đơn này
         * có:
         *
         *   user_id = NULL
         */
        if (
            Auth::hasRole(
                ['admin', 'manager', 'cashier']
            )
        ) {
            return $filters;
        }

        /*
         * Customer chỉ được xem đơn của chính mình.
         */
        if (
            Auth::hasRole(
                ['customer']
            )
        ) {
            $customer =
                Customer::findByUserId(
                    (int) Auth::id()
                );

            $filters['customer_id'] =
                $customer
                    ? (int) $customer['id']
                    : -1;
        }

        return $filters;
    }

    private function canView(
        array $order
    ): bool {
        /*
         * Admin / manager / cashier:
         * được xem toàn bộ đơn.
         */
        if (
            Auth::hasRole(
                [
                    'admin',
                    'manager',
                    'cashier',
                ]
            )
        ) {
            return true;
        }

        /*
         * Customer:
         * chỉ được xem đơn của customer profile
         * đang đăng nhập.
         */
        if (
            Auth::hasRole(
                ['customer']
            )
        ) {
            $customer =
                Customer::findByUserId(
                    (int) Auth::id()
                );

            if (!$customer) {
                return false;
            }

            return
                (int) (
                    $order['customer_id']
                    ?? 0
                )
                ===
                (int) $customer['id'];
        }

        return false;
    }
}