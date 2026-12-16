<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;

final class PosController
{
    public function indexPage(Request $request): void
    {
        Response::view(
            'pos/index',
            [
                'pageTitle'  => 'Bán hàng',
                'activeMenu' => 'pos',
                'categories' => Category::all(),
                'products'   => Product::forPos(),

                'paymentSettings' => [
                    'bank_name' =>
                        Setting::get(
                            'bank_name',
                            ''
                        ),

                    'bank_bin' =>
                        Setting::get(
                            'bank_bin',
                            ''
                        ),

                    'bank_account_number' =>
                        Setting::get(
                            'bank_account_number',
                            ''
                        ),

                    'bank_account_name' =>
                        Setting::get(
                            'bank_account_name',
                            ''
                        ),

                    'bank_transfer_note_prefix' =>
                        Setting::get(
                            'bank_transfer_note_prefix',
                            'THANHTOAN'
                        ),
                ],
            ],
            layout: 'layouts/pos'
        );
    }

    /**
     * Live product grid for POS.
     */
    public function apiProducts(Request $request): void
    {
        Response::ok(
            Product::forPos(
                (string) $request->query(
                    'search',
                    ''
                ),
                $request->query('category_id')
                    ? (int) $request->query('category_id')
                    : null
            )
        );
    }

    /**
     * Search customers from POS.
     */
    public function apiSearchCustomers(Request $request): void
    {
        $term = (string) $request->query(
            'search',
            ''
        );

        $all = Customer::paginate(
            $term,
            1,
            20
        )['data'];

        Response::ok($all);
    }

    /**
     * POST /api/orders
     *
     * POS checkout performed by a staff user.
     */
    public function checkout(Request $request): void
    {
        $v = Validator::make(
            $request->all(),
            [
                'items'          => 'required|array',
                'payment_method' => 'required|in:cash,card,transfer',
                'customer_id'    => 'nullable|integer',
                'discount'       => 'nullable|numeric|min:0',
                'note'           => 'nullable|string',
            ]
        );

        if ($v->fails()) {
            Response::validationError(
                $v->errors()
            );
            return;
        }

        $payload = $v->validated();

        $payload['items'] = $request->input(
            'items',
            []
        );

        try {
            $order = Order::createFromPos(
                $payload,
                (int) Auth::id()
            );
        } catch (\RuntimeException $e) {
            Response::fail(
                $e->getMessage()
            );
            return;
        }

        Response::created(
            $order,
            "Thanh toán thành công - Đơn {$order['code']}"
        );
    }

    /**
     * POST /api/customer/orders
     *
     * Customer online checkout.
     *
     * IMPORTANT:
     * - Không nhận customer_id từ browser.
     * - Không nhận unit_price từ browser.
     * - Backend tự xác định customer từ Auth::id().
     * - Order::createFromCustomer() sẽ:
     *      customer_id = customer profile
     *      user_id     = NULL
     */
    public function customerCheckout(Request $request): void
    {
        $v = Validator::make(
            $request->all(),
            [
                'items' =>
                    'required|array',

                'payment_method' =>
                    'required|in:cod,online',

                'note' =>
                    'nullable|string',
            ]
        );

        if ($v->fails()) {
            Response::validationError(
                $v->errors()
            );
            return;
        }

        $items = $request->input(
            'items',
            []
        );

        if (!is_array($items) || !$items) {
            Response::fail(
                'Giỏ hàng đang trống.'
            );
            return;
        }

        $cleanItems = [];

        foreach ($items as $item) {
            if (!is_array($item)) {
                Response::fail(
                    'Dữ liệu sản phẩm không hợp lệ.'
                );
                return;
            }

            $productId = (int) (
                $item['product_id'] ?? 0
            );

            $quantity = (int) (
                $item['quantity'] ?? 0
            );

            if (
                $productId <= 0
                || $quantity <= 0
            ) {
                Response::fail(
                    'Sản phẩm hoặc số lượng không hợp lệ.'
                );
                return;
            }

            $cleanItems[] = [
                'product_id' => $productId,
                'quantity'   => $quantity,
            ];
        }

        /*
         * Không lấy customer_id từ request.
         * Auth::id() là tài khoản customer
         * đang đăng nhập.
         */
        $userId = (int) Auth::id();

        if ($userId <= 0) {
            Response::fail(
                'Phiên đăng nhập không hợp lệ.'
            );
            return;
        }

        /*
         * Order::createFromCustomer() hiện tại
         * nhận đúng 2 tham số:
         *
         *   createFromCustomer(array $payload, int $userId)
         *
         * Payload phải chứa items và payment_method.
         */
        $payload = [
            'items' => $cleanItems,

            'receiver_name' => trim(
                (string) $request->input('receiver_name', '')
            ),

            'receiver_phone' => trim(
                (string) $request->input('receiver_phone', '')
            ),

            'receiver_email' => trim(
                (string) $request->input('receiver_email', '')
            ),

            'shipping_address' => trim(
                (string) $request->input('shipping_address', '')
            ),

            'note' => trim(
                (string) $request->input('note', '')
            ),

            'payment_method' => trim(
                (string) $request->input('payment_method', 'cod')
            ),

            'bank_name' => trim(
                (string) $request->input('bank_name', '')
            ),

            'bank_account' => trim(
                (string) $request->input('bank_account', '')
            ),

            'bank_holder' => trim(
                (string) $request->input('bank_holder', '')
            ),
        ];

        try {
            $order = Order::createFromCustomer(
                $payload,
                $userId
            );
        } catch (\RuntimeException $e) {
            Response::fail(
                $e->getMessage()
            );
            return;
        }

        Response::created(
            $order,
            "Đặt hàng thành công - Đơn {$order['code']}"
        );
    }
}