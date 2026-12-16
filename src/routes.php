<?php

declare(strict_types=1);

/**
 * @var \App\Core\Router $router
 */

use App\Controllers\AuthController;
use App\Controllers\AccountController;
use App\Controllers\CategoryController;
use App\Controllers\CustomerController;
use App\Controllers\CustomerPageController;
use App\Controllers\DashboardController;
use App\Controllers\InventoryController;
use App\Controllers\OrderController;
use App\Controllers\PosController;
use App\Controllers\ProductController;
use App\Controllers\ReportController;
use App\Controllers\SettingsController;
use App\Controllers\SupplierController;
use App\Controllers\UserController;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;

$roles = static fn (array $r) => [
    RoleMiddleware::class,
    [$r],
];

$STAFF = $roles([
    'admin',
    'manager',
    'cashier',
]);

$BACK_OFFICE = $roles([
    'admin',
    'manager',
]);

$ADMIN_ONLY = $roles([
    'admin',
]);

$SHOP_USERS = $roles([
    'admin',
    'manager',
    'cashier',
    'customer',
    'viewer',
]);

$ORDER_USERS = $roles([
    'admin',
    'manager',
    'cashier',
    'customer',
]);

$CUSTOMER = $roles([
    'customer',
]);

// ============================================================= AUTH =====

$router->get(
    '/login',
    [AuthController::class, 'loginPage']
);

$router->post(
    '/login',
    [AuthController::class, 'login']
);

$router->get(
    '/register',
    [AuthController::class, 'registerPage']
);

$router->post(
    '/register',
    [AuthController::class, 'register']
);

$router->get(
    '/reset-password',
    [AuthController::class, 'resetPasswordPage']
);

/*
 * API authentication công khai.
 *
 * Các route này không yêu cầu đăng nhập:
 *
 * - login
 * - forgot password
 * - verify password reset OTP
 * - reset password
 */
$router->post(
    '/api/auth/login',
    [AuthController::class, 'login']
);

$router->post(
    '/api/auth/forgot-password',
    [AuthController::class, 'forgotPassword']
);

$router->post(
    '/api/auth/verify-password-reset-otp',
    [AuthController::class, 'verifyPasswordResetOtp']
);

$router->post(
    '/api/auth/reset-password',
    [AuthController::class, 'resetPassword']
);

$router->post(
    '/logout',
    [AuthController::class, 'logout'],
    [AuthMiddleware::class]
);


// ============================================================= PAGES ====

$router->get(
    '/',
    [DashboardController::class, 'index']
);

$router->get(
    '/products',
    [ProductController::class, 'indexPage']
);

$router->get(
    '/products/{id}',
    [ProductController::class, 'showPage']
);

$router->get(
    '/products/{id}/edit',
    [ProductController::class, 'editPage'],
    [
        AuthMiddleware::class,
        $BACK_OFFICE,
    ]
);

$router->get(
    '/products/barcode/{code}',
    [ProductController::class, 'barcodeImage'],
    [AuthMiddleware::class]
);

$router->get(
    '/about',
    [CustomerPageController::class, 'aboutPage']
);

$router->get(
    '/contact',
    [CustomerPageController::class, 'contactPage']
);

$router->get(
    '/policies/1',
    [CustomerPageController::class, 'policyPaymentPage']
);
$router->get(
    '/policies/2',
    [CustomerPageController::class, 'policyShippingPage']
);

$router->get(
    '/policies/3',
    [CustomerPageController::class, 'policyReturnPage']
);

$router->get(
    '/policies/4',
    [CustomerPageController::class, 'policyPrivacyPage']
);

$router->get(
    '/policies/5',
    [CustomerPageController::class, 'policyTermsPage']
);

$router->get(
    '/cart',
    [CustomerPageController::class, 'cartPage']
);

$router->get(
    '/categories',
    [CategoryController::class, 'indexPage'],
    [
        AuthMiddleware::class,
        $BACK_OFFICE,
    ]
);

$router->get(
    '/suppliers',
    [SupplierController::class, 'indexPage'],
    [
        AuthMiddleware::class,
        $BACK_OFFICE,
    ]
);

$router->get(
    '/suppliers/{id}',
    [SupplierController::class, 'showPage'],
    [
        AuthMiddleware::class,
        $BACK_OFFICE,
    ]
);

$router->get(
    '/customers',
    [CustomerController::class, 'indexPage'],
    [
        AuthMiddleware::class,
        $STAFF,
    ]
);

$router->get(
    '/customers/{id}',
    [CustomerController::class, 'showPage'],
    [
        AuthMiddleware::class,
        $STAFF,
    ]
);

$router->get(
    '/inventory',
    [InventoryController::class, 'indexPage'],
    [
        AuthMiddleware::class,
        $BACK_OFFICE,
    ]
);

$router->get(
    '/inventory/import',
    [InventoryController::class, 'importPage'],
    [
        AuthMiddleware::class,
        $BACK_OFFICE,
    ]
);

$router->get(
    '/inventory/export',
    [InventoryController::class, 'exportPage'],
    [
        AuthMiddleware::class,
        $BACK_OFFICE,
    ]
);

$router->get(
    '/inventory/adjust',
    [InventoryController::class, 'adjustPage'],
    [
        AuthMiddleware::class,
        $BACK_OFFICE,
    ]
);

$router->get(
    '/orders',
    [OrderController::class, 'indexPage'],
    [
        AuthMiddleware::class,
        $ORDER_USERS,
    ]
);

$router->get(
    '/orders/{id}',
    [OrderController::class, 'detailPage'],
    [
        AuthMiddleware::class,
        $ORDER_USERS,
    ]
);

$router->get(
    '/pos',
    [PosController::class, 'indexPage'],
    [
        AuthMiddleware::class,
        $STAFF,
    ]
);

$router->get(
    '/reports/revenue',
    [ReportController::class, 'revenuePage'],
    [
        AuthMiddleware::class,
        $BACK_OFFICE,
    ]
);

$router->get(
    '/reports/profit',
    [ReportController::class, 'profitPage'],
    [
        AuthMiddleware::class,
        $BACK_OFFICE,
    ]
);

$router->get(
    '/reports/top-products',
    [ReportController::class, 'topProductsPage'],
    [
        AuthMiddleware::class,
        $BACK_OFFICE,
    ]
);

$router->get(
    '/reports/revenue/export/excel',
    [ReportController::class, 'exportRevenueExcel'],
    [
        AuthMiddleware::class,
        $BACK_OFFICE,
    ]
);

$router->get(
    '/reports/revenue/export/pdf',
    [ReportController::class, 'exportRevenuePdf'],
    [
        AuthMiddleware::class,
        $BACK_OFFICE,
    ]
);

$router->get(
    '/reports/profit/export/excel',
    [ReportController::class, 'exportProfitExcel'],
    [
        AuthMiddleware::class,
        $BACK_OFFICE,
    ]
);

$router->get(
    '/reports/profit/export/pdf',
    [ReportController::class, 'exportProfitPdf'],
    [
        AuthMiddleware::class,
        $BACK_OFFICE,
    ]
);

$router->get(
    '/reports/top-products/export/excel',
    [ReportController::class, 'exportTopProductsExcel'],
    [
        AuthMiddleware::class,
        $BACK_OFFICE,
    ]
);

$router->get(
    '/reports/top-products/export/pdf',
    [ReportController::class, 'exportTopProductsPdf'],
    [
        AuthMiddleware::class,
        $BACK_OFFICE,
    ]
);

$router->get(
    '/users',
    [UserController::class, 'indexPage'],
    [
        AuthMiddleware::class,
        $ADMIN_ONLY,
    ]
);

$router->get(
    '/users/create',
    [UserController::class, 'createPage'],
    [
        AuthMiddleware::class,
        $ADMIN_ONLY,
    ]
);

$router->get(
    '/users/{id}/edit',
    [UserController::class, 'editPage'],
    [
        AuthMiddleware::class,
        $ADMIN_ONLY,
    ]
);

$router->get(
    '/account',
    [AccountController::class, 'indexPage'],
    [AuthMiddleware::class]
);

$router->get(
    '/settings',
    [SettingsController::class, 'indexPage'],
    [
        AuthMiddleware::class,
        $ADMIN_ONLY,
    ]
);


// ============================================================== API =====
// ========================================================= PUBLIC CUSTOMER PRODUCTS ====

$router->get(
    '/api/products',
    [ProductController::class, 'apiIndex']
);

$router->get(
    '/api/products/{id}',
    [ProductController::class, 'apiShow']
);
$router->group(
    '/api',
    [AuthMiddleware::class],
    function ($router) use (
        $STAFF,
        $BACK_OFFICE,
        $ADMIN_ONLY,
        $SHOP_USERS,
        $ORDER_USERS,
        $CUSTOMER
    ) {

        // ====================================================== AUTH

        $router->get(
            '/auth/me',
            [AuthController::class, 'me']
        );

        $router->post(
            '/auth/logout',
            [AuthController::class, 'logout']
        );


        // ========================================================= PRODUCTS

        

        $router->get(
            '/products/export',
            [ProductController::class, 'exportExcel'],
            [$BACK_OFFICE]
        );

        $router->get(
            '/products/lookup',
            [ProductController::class, 'apiLookupBarcode']
        );

        $router->post(
            '/products',
            [ProductController::class, 'apiStore'],
            [$BACK_OFFICE]
        );

        $router->put(
            '/products/{id}',
            [ProductController::class, 'apiUpdate'],
            [$BACK_OFFICE]
        );

        $router->delete(
            '/products/{id}',
            [ProductController::class, 'apiDestroy'],
            [$BACK_OFFICE]
        );


        // ====================================================== CATEGORIES

        $router->get(
            '/categories',
            [CategoryController::class, 'apiIndex']
        );

        $router->post(
            '/categories',
            [CategoryController::class, 'apiStore'],
            [$BACK_OFFICE]
        );

        $router->put(
            '/categories/{id}',
            [CategoryController::class, 'apiUpdate'],
            [$BACK_OFFICE]
        );

        $router->delete(
            '/categories/{id}',
            [CategoryController::class, 'apiDestroy'],
            [$BACK_OFFICE]
        );


        // ====================================================== SUPPLIERS

        $router->get(
            '/suppliers',
            [SupplierController::class, 'apiIndex']
        );

        $router->post(
            '/suppliers',
            [SupplierController::class, 'apiStore'],
            [$BACK_OFFICE]
        );

        $router->put(
            '/suppliers/{id}',
            [SupplierController::class, 'apiUpdate'],
            [$BACK_OFFICE]
        );

        $router->delete(
            '/suppliers/{id}',
            [SupplierController::class, 'apiDestroy'],
            [$BACK_OFFICE]
        );


        // ====================================================== CUSTOMERS

        $router->get(
            '/customers',
            [CustomerController::class, 'apiIndex']
        );

        $router->post(
            '/customers',
            [CustomerController::class, 'apiStore']
        );

        $router->put(
            '/customers/{id}',
            [CustomerController::class, 'apiUpdate']
        );

        $router->delete(
            '/customers/{id}',
            [CustomerController::class, 'apiDestroy'],
            [$BACK_OFFICE]
        );


        // ====================================================== INVENTORY

        $router->get(
            '/inventory',
            [InventoryController::class, 'apiIndex'],
            [$BACK_OFFICE]
        );

        $router->get(
            '/inventory/low-stock',
            [InventoryController::class, 'apiLowStock'],
            [$BACK_OFFICE]
        );

        $router->post(
            '/inventory/import',
            [InventoryController::class, 'apiImport'],
            [$BACK_OFFICE]
        );

        $router->post(
            '/inventory/export',
            [InventoryController::class, 'apiExport'],
            [$BACK_OFFICE]
        );

        $router->post(
            '/inventory/adjust',
            [InventoryController::class, 'apiAdjust'],
            [$BACK_OFFICE]
        );

        $router->get(
            '/stock-movements',
            [InventoryController::class, 'apiMovements'],
            [$BACK_OFFICE]
        );


        // ======================================================== ORDERS

        $router->get(
            '/orders',
            [OrderController::class, 'apiIndex'],
            [$ORDER_USERS]
        );

        $router->post(
            '/orders',
            [PosController::class, 'checkout'],
            [$STAFF]
        );

        $router->get(
            '/orders/{id}',
            [OrderController::class, 'apiShow'],
            [$ORDER_USERS]
        );

        $router->post(
            '/customer/orders',
            [PosController::class, 'customerCheckout'],
            [$CUSTOMER]
        );

        $router->post(
            '/orders/{id}/confirm',
            [OrderController::class, 'apiConfirmPayment'],
            [$STAFF]
        );

        $router->post(
            '/orders/{id}/cancel',
            [OrderController::class, 'apiCancel'],
            [$STAFF]
        );

        $router->post(
            '/orders/{id}/refund',
            [OrderController::class, 'apiRefund'],
            [$BACK_OFFICE]
        );


        // =========================================================== POS

        $router->get(
            '/pos/products',
            [PosController::class, 'apiProducts'],
            [$STAFF]
        );

        $router->get(
            '/pos/customers',
            [PosController::class, 'apiSearchCustomers'],
            [$STAFF]
        );


        // ======================================================== REPORTS

        $router->get(
            '/reports/revenue',
            [ReportController::class, 'apiRevenue'],
            [$BACK_OFFICE]
        );

        $router->get(
            '/reports/revenue-summary',
            [ReportController::class, 'apiRevenueSummary'],
            [$BACK_OFFICE]
        );

        $router->get(
            '/reports/profit',
            [ReportController::class, 'apiProfit'],
            [$BACK_OFFICE]
        );

        $router->get(
            '/reports/top-products',
            [ReportController::class, 'apiTopProducts'],
            [$BACK_OFFICE]
        );

        $router->get(
            '/reports/slow-products',
            [ReportController::class, 'apiSlowProducts'],
            [$BACK_OFFICE]
        );

        $router->get(
            '/reports/inventory-valuation',
            [ReportController::class, 'apiInventoryValuation'],
            [$BACK_OFFICE]
        );


        // ========================================================== USERS

        $router->get(
            '/users',
            [UserController::class, 'apiIndex'],
            [$ADMIN_ONLY]
        );

        $router->post(
            '/users',
            [UserController::class, 'apiStore'],
            [$ADMIN_ONLY]
        );

        $router->put(
            '/users/{id}',
            [UserController::class, 'apiUpdate'],
            [$ADMIN_ONLY]
        );

        $router->delete(
            '/users/{id}',
            [UserController::class, 'apiDestroy'],
            [$ADMIN_ONLY]
        );


        // ========================================================= ACCOUNT

        $router->get(
            '/account',
            [AccountController::class, 'apiShow'],
            []
        );

        $router->put(
            '/account',
            [AccountController::class, 'apiUpdate'],
            []
        );

        $router->put(
            '/account/password',
            [AccountController::class, 'apiChangePassword'],
            []
        );


        // ========================================================= SETTINGS

        $router->get(
            '/settings',
            [SettingsController::class, 'apiIndex'],
            [$ADMIN_ONLY]
        );

        $router->post(
            '/settings',
            [SettingsController::class, 'apiSave'],
            [$ADMIN_ONLY]
        );
    }
);