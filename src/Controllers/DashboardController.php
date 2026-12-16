<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;

final class DashboardController
{
    public function index(Request $request): void
    {
        $user = Auth::user();

        $role =
            $user['role']
            ?? null;

        /*
         * Guest và customer dùng chung trang cửa hàng:
         * /
         *
         * Guest chưa đăng nhập vẫn được xem website,
         * danh mục và sản phẩm.
         *
         * Chỉ chức năng đặt hàng mới yêu cầu
         * tài khoản customer.
         */
        if (
            $role === null
            || $role === 'customer'
        ) {
            Response::view('dashboard/customer', [
                'pageTitle'  => 'Cửa hàng',
                'activeMenu' => 'dashboard',
                'categories' => Category::all(),
            ]);

            return;
        }

        /*
         * Dashboard nội bộ dành cho tài khoản
         * quản trị / quản lý / nhân viên.
         */
        $monthStart = date('Y-m-01');
        $today = date('Y-m-d');

        Response::view('dashboard/index', [
            'pageTitle'  => 'Trang chủ',
            'activeMenu' => 'dashboard',

            'kpi' => [
                'revenue_today'   => Order::revenueToday(),
                'orders_today'    => Order::countToday(),
                'total_products'  => Product::totalCount(),
                'low_stock_count' => Inventory::lowStockCount(),
            ],

            'revenueSeries' => Order::revenueLastNDays(7),

            'topProducts' => Product::topSelling(
                $monthStart,
                $today,
                5
            ),

            'recentOrders' => Order::recent(10),

            'lowStockItems' => array_slice(
                Inventory::lowStock(),
                0,
                8
            ),
        ]);
    }
}