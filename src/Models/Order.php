<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class Order
{
    /**
     * The single most important transaction in the app: a POS sale.
     * Locks every product row, checks stock, writes order + order_items,
     * deducts inventory, appends stock_movements, and updates the customer's
     * loyalty points — all inside one DB transaction so nothing half-applies.
     *
     * @param array{customer_id?:int|null,discount?:float,payment_method:string,
     *               items:array<int,array{product_id:int,quantity:int,unit_price:float,discount?:float}>} $payload
     * @throws \RuntimeException when any item has insufficient stock
     */
    public static function createFromPos(array $payload, int $userId): array
    {
        return Database::transaction(function (PDO $pdo) use ($payload, $userId) {
            $items = $payload['items'];

            if (empty($items)) {
                throw new \RuntimeException(
                    'Đơn hàng chưa có sản phẩm.'
                );
            }

            $subtotal = 0.0;
            $preparedItems = [];

            foreach ($items as $item) {
                $productId = (int) $item['product_id'];
                $qty = (int) $item['quantity'];
                $unitPrice = (float) $item['unit_price'];
                $itemDiscount = (float) ($item['discount'] ?? 0);

                if ($qty <= 0) {
                    throw new \RuntimeException(
                        'Số lượng sản phẩm không hợp lệ.'
                    );
                }

                $inv = Inventory::lockForUpdate(
                    $pdo,
                    $productId
                );

                if ($inv === null) {
                    throw new \RuntimeException(
                        "Sản phẩm #{$productId} không tồn tại trong kho."
                    );
                }

                if ($inv['quantity'] < $qty) {
                    $product = self::productName(
                        $pdo,
                        $productId
                    );

                    throw new \RuntimeException(
                        "Không đủ hàng: \"{$product}\" chỉ còn "
                        . $inv['quantity']
                        . " nhưng cần "
                        . $qty
                        . "."
                    );
                }

                $lineSubtotal =
                    ($qty * $unitPrice)
                    - $itemDiscount;

                $subtotal += $lineSubtotal;

                $preparedItems[] = [
                    'product_id' => $productId,
                    'quantity'   => $qty,
                    'unit_price' => $unitPrice,
                    'discount'   => $itemDiscount,
                    'subtotal'   => $lineSubtotal,
                ];
            }

            $orderDiscount =
                (float) ($payload['discount'] ?? 0);

            $tax =
                (float) ($payload['tax'] ?? 0);

            $total =
                $subtotal
                - $orderDiscount
                + $tax;

            $code =
                generate_order_code();

            $orderStmt = $pdo->prepare(
                'INSERT INTO orders (
                    code,
                    customer_id,
                    user_id,
                    subtotal,
                    discount,
                    tax,
                    total,
                    paid_amount,
                    payment_method,
                    status,
                    note,
                    created_at
                )
                VALUES (
                    :code,
                    :customer_id,
                    :user_id,
                    :subtotal,
                    :discount,
                    :tax,
                    :total,
                    :paid_amount,
                    :payment_method,
                    "paid",
                    :note,
                    NOW()
                )'
            );

            $orderStmt->execute([
                'code'           => $code,
                'customer_id'    => $payload['customer_id'] ?: null,
                'user_id'        => $userId,
                'subtotal'       => $subtotal,
                'discount'       => $orderDiscount,
                'tax'            => $tax,
                'total'          => $total,
                'paid_amount'    => $total,
                'payment_method' => $payload['payment_method'],
                'note'           => $payload['note'] ?? null,
            ]);

            $orderId =
                (int) $pdo->lastInsertId();

            $itemStmt = $pdo->prepare(
                'INSERT INTO order_items (
                    order_id,
                    product_id,
                    quantity,
                    unit_price,
                    discount,
                    subtotal
                )
                VALUES (
                    :order_id,
                    :product_id,
                    :quantity,
                    :unit_price,
                    :discount,
                    :subtotal
                )'
            );

            foreach ($preparedItems as $line) {
                $itemStmt->execute([
                    'order_id'   => $orderId,
                    'product_id' => $line['product_id'],
                    'quantity'   => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'discount'   => $line['discount'],
                    'subtotal'   => $line['subtotal'],
                ]);

                Inventory::adjustQuantity(
                    $pdo,
                    $line['product_id'],
                    -$line['quantity']
                );

                StockMovement::record($pdo, [
                    'product_id' => $line['product_id'],
                    'type'       => 'OUT',
                    'quantity'   => $line['quantity'],
                    'ref_code'   => $code,
                    'reason'     => 'sale',
                    'note'       => "Bán hàng qua POS - đơn {$code}",
                    'user_id'    => $userId,
                ]);
            }

            if (!empty($payload['customer_id'])) {
                Customer::applySpending(
                    (int) $payload['customer_id'],
                    $total
                );
            }

            return self::find(
                $orderId,
                $pdo
            );
        });
    }

    private static function productName(
        PDO $pdo,
        int $productId
    ): string {
        $stmt = $pdo->prepare(
            'SELECT name
             FROM products
             WHERE id = :id'
        );

        $stmt->execute([
            'id' => $productId,
        ]);

        return (string) (
            $stmt->fetchColumn()
            ?: "SP#{$productId}"
        );
    }

    public static function paginate(
        array $filters = [],
        int $page = 1,
        int $perPage = 20
    ): array {
        $conditions = [];
        $params = [];

        if (!empty($filters['from'])) {
            $conditions[] =
                'o.created_at >= :from';

            $params['from'] =
                $filters['from']
                . ' 00:00:00';
        }

        if (!empty($filters['to'])) {
            $conditions[] =
                'o.created_at <= :to';

            $params['to'] =
                $filters['to']
                . ' 23:59:59';
        }

        if (!empty($filters['status'])) {
            $conditions[] =
                'o.status = :status';

            $params['status'] =
                $filters['status'];
        }

        if (!empty($filters['customer_id'])) {
            $conditions[] =
                'o.customer_id = :customer_id';

            $params['customer_id'] =
                (int) $filters['customer_id'];
        }

        if (!empty($filters['user_id'])) {
            $conditions[] =
                'o.user_id = :user_id';

            $params['user_id'] =
                (int) $filters['user_id'];
        }

        $where =
            $conditions
                ? 'WHERE ' . implode(
                    ' AND ',
                    $conditions
                )
                : '';

        $offset =
            max(
                0,
                ($page - 1) * $perPage
            );

        $sql = "SELECT
            o.*,

            c.name AS customer_name,

            CASE
                WHEN u.role = 'customer' THEN NULL
                ELSE u.full_name
            END AS user_name,

            (
                SELECT COUNT(*)
                FROM order_items oi
                WHERE oi.order_id = o.id
            ) AS item_count

        FROM orders o

        LEFT JOIN customers c
            ON c.id = o.customer_id

        LEFT JOIN users u
            ON u.id = o.user_id

        {$where}

        ORDER BY o.created_at DESC

        LIMIT :limit OFFSET :offset";

        $stmt =
            Database::connection()
                ->prepare($sql);

        foreach ($params as $k => $v) {
            $stmt->bindValue(
                $k,
                $v
            );
        }

        $stmt->bindValue(
            'limit',
            $perPage,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            'offset',
            $offset,
            PDO::PARAM_INT
        );

        $stmt->execute();

        $rows =
            $stmt->fetchAll();

        $countStmt =
            Database::connection()
                ->prepare(
                    "SELECT COUNT(*)
                     FROM orders o
                     {$where}"
                );

        foreach ($params as $k => $v) {
            $countStmt->bindValue(
                $k,
                $v
            );
        }

        $countStmt->execute();

        $total =
            (int) $countStmt->fetchColumn();

        return [
            'data' =>
                $rows,

            'total' =>
                $total,

            'page' =>
                $page,

            'per_page' =>
                $perPage,
        ];
    }

    public static function find(
        int $id,
        ?PDO $pdo = null
    ): ?array {
        $pdo ??=
            Database::connection();

        $stmt = $pdo->prepare(
            "SELECT
                o.*,

                CASE
                    WHEN c.name IS NOT NULL THEN c.name
                    WHEN u.role = 'customer' THEN u.full_name
                    ELSE NULL
                END AS customer_name,

                c.phone AS customer_phone,

                CASE
                    WHEN u.role = 'customer' THEN NULL
                    ELSE u.full_name
                END AS user_name

            FROM orders o

            LEFT JOIN customers c
                ON c.id = o.customer_id

            LEFT JOIN users u
                ON u.id = o.user_id

            WHERE o.id = :id"
        );

        $stmt->execute([
            'id' => $id,
        ]);

        $order =
            $stmt->fetch();

        if (!$order) {
            return null;
        }

        $order['items'] =
            OrderItem::forOrder(
                $id,
                $pdo
            );

        return $order;
    }

    public static function findByCode(
        string $code
    ): ?array {
        $stmt =
            Database::connection()
                ->prepare(
                    'SELECT id
                     FROM orders
                     WHERE code = :code'
                );

        $stmt->execute([
            'code' => $code,
        ]);

        $id =
            $stmt->fetchColumn();

        return $id
            ? self::find((int) $id)
            : null;
    }

    /**
     * Cancel is only valid while an order is still "pending"
     * and inventory has not been touched.
     */
    public static function cancel(
        int $orderId
    ): void {
        Database::connection()
            ->prepare(
                "UPDATE orders
                 SET status = 'cancelled'
                 WHERE id = :id
                 AND status = 'pending'"
            )
            ->execute([
                'id' => $orderId,
            ]);
    }

    /**
     * Confirm a pending customer order as paid/completed.
     *
     * - Only pending orders can be confirmed.
     * - Cash (COD) and transfer (online) are supported.
     * - Stock is deducted only at confirmation time.
     * - Stock movement and customer spending are recorded
     *   in the same transaction.
     */
    public static function confirmPayment(
        int $orderId,
        int $userId
    ): array {
        return Database::transaction(
            function (PDO $pdo) use (
                $orderId,
                $userId
            ) {
                $orderStmt =
                    $pdo->prepare(
                        'SELECT *
                         FROM orders
                         WHERE id = :id
                         LIMIT 1
                         FOR UPDATE'
                    );

                $orderStmt->execute([
                    'id' => $orderId,
                ]);

                $order =
                    $orderStmt->fetch();

                if (!$order) {
                    throw new \RuntimeException(
                        'Không tìm thấy đơn hàng.'
                    );
                }

                if (
                    $order['status']
                    !== 'pending'
                ) {
                    throw new \RuntimeException(
                        'Chỉ có thể xác nhận đơn hàng đang ở trạng thái chờ xử lý.'
                    );
                }

                if (
                    !in_array(
                        $order['payment_method'],
                        ['cash', 'transfer'],
                        true
                    )
                ) {
                    throw new \RuntimeException(
                        'Phương thức thanh toán của đơn hàng không hợp lệ.'
                    );
                }

                $items =
                    OrderItem::forOrder(
                        $orderId,
                        $pdo
                    );

                if (empty($items)) {
                    throw new \RuntimeException(
                        'Đơn hàng không có sản phẩm.'
                    );
                }

                foreach ($items as $item) {
                    $productId =
                        (int) $item['product_id'];

                    $quantity =
                        (int) $item['quantity'];

                    if (
                        $productId <= 0
                        || $quantity <= 0
                    ) {
                        throw new \RuntimeException(
                            'Dữ liệu sản phẩm trong đơn hàng không hợp lệ.'
                        );
                    }

                    $inventory =
                        Inventory::lockForUpdate(
                            $pdo,
                            $productId
                        );

                    if (
                        $inventory === null
                    ) {
                        throw new \RuntimeException(
                            "Sản phẩm #{$productId} không tồn tại trong kho."
                        );
                    }

                    if (
                        (int) $inventory['quantity']
                        < $quantity
                    ) {
                        $productName =
                            self::productName(
                                $pdo,
                                $productId
                            );

                        throw new \RuntimeException(
                            'Không đủ hàng để hoàn tất đơn: "'
                            . $productName
                            . '" chỉ còn '
                            . (int) $inventory['quantity']
                            . ' nhưng đơn cần '
                            . $quantity
                            . '.'
                        );
                    }

                    Inventory::adjustQuantity(
                        $pdo,
                        $productId,
                        -$quantity
                    );

                    StockMovement::record(
                        $pdo,
                        [
                            'product_id' =>
                                $productId,

                            'type' =>
                                'OUT',

                            'quantity' =>
                                $quantity,

                            'ref_code' =>
                                $order['code'],

                            'reason' =>
                                'sale',

                            'note' =>
                                "Xác nhận thanh toán - đơn {$order['code']}",

                            'user_id' =>
                                $userId,
                        ]
                    );
                }

                if (
                    !empty(
                        $order['customer_id']
                    )
                ) {
                    Customer::applySpending(
                        (int) $order['customer_id'],
                        (float) $order['total']
                    );
                }

                $updateStmt =
                    $pdo->prepare(
                        'UPDATE orders
                         SET status = "paid",
                             paid_amount = total
                         WHERE id = :id
                           AND status = "pending"'
                    );

                $updateStmt->execute([
                    'id' => $orderId,
                ]);

                if (
                    $updateStmt->rowCount()
                    !== 1
                ) {
                    throw new \RuntimeException(
                        'Không thể xác nhận thanh toán cho đơn hàng.'
                    );
                }

                return self::find(
                    $orderId,
                    $pdo
                );
            }
        );
    }

    /**
     * Refund a paid order:
     * restock every line item and reverse loyalty points.
     */
    public static function refund(
        int $orderId,
        int $userId
    ): void {
        Database::transaction(
            function (PDO $pdo) use (
                $orderId,
                $userId
            ) {
                $order =
                    self::find(
                        $orderId,
                        $pdo
                    );

                if (
                    !$order
                    || $order['status']
                    !== 'paid'
                ) {
                    throw new \RuntimeException(
                        'Chỉ có thể hoàn trả đơn hàng đã thanh toán.'
                    );
                }

                foreach (
                    $order['items']
                    as $item
                ) {
                    Inventory::adjustQuantity(
                        $pdo,
                        (int) $item['product_id'],
                        (int) $item['quantity']
                    );

                    StockMovement::record(
                        $pdo,
                        [
                            'product_id' =>
                                (int) $item['product_id'],

                            'type' =>
                                'IN',

                            'quantity' =>
                                (int) $item['quantity'],

                            'ref_code' =>
                                $order['code'],

                            'reason' =>
                                'refund',

                            'note' =>
                                "Hoàn hàng - đơn {$order['code']}",

                            'user_id' =>
                                $userId,
                        ]
                    );
                }

                $pdo->prepare(
                    "UPDATE orders
                     SET status = 'refunded'
                     WHERE id = :id"
                )->execute([
                    'id' => $orderId,
                ]);

                if (
                    !empty(
                        $order['customer_id']
                    )
                ) {
                    Customer::applySpending(
                        (int) $order['customer_id'],
                        -(float) $order['total']
                    );
                }
            }
        );
    }

    // ---------------- dashboard / report aggregates ----------------

    public static function revenueToday(): float
    {
        return (float) Database::connection()
            ->query(
                "SELECT COALESCE(SUM(total),0)
                 FROM orders
                 WHERE status = 'paid'
                 AND DATE(created_at) = CURDATE()"
            )
            ->fetchColumn();
    }

    public static function countToday(): int
    {
        return (int) Database::connection()
            ->query(
                "SELECT COUNT(*)
                 FROM orders
                 WHERE DATE(created_at) = CURDATE()
                 AND status != 'cancelled'"
            )
            ->fetchColumn();
    }

    public static function recent(
        int $limit = 10
    ): array {
        $stmt =
            Database::connection()
                ->prepare(
                    'SELECT
                        o.*,
                        c.name AS customer_name,
                        u.full_name AS user_name

                     FROM orders o

                     LEFT JOIN customers c
                        ON c.id = o.customer_id

                     LEFT JOIN users u
                        ON u.id = o.user_id

                     ORDER BY o.created_at DESC
                     LIMIT :limit'
                );

        $stmt->bindValue(
            'limit',
            $limit,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Daily revenue for the last N days
     * (fills zero-revenue days too),
     * for the dashboard line chart.
     */
    public static function revenueLastNDays(
        int $days = 7
    ): array {
        $stmt =
            Database::connection()
                ->prepare(
                    "SELECT
                        DATE(created_at) AS day,
                        SUM(total) AS revenue

                     FROM orders

                     WHERE status = 'paid'
                     AND created_at >= DATE_SUB(
                         CURDATE(),
                         INTERVAL :days DAY
                     )

                     GROUP BY DATE(created_at)"
                );

        $stmt->bindValue(
            'days',
            $days - 1,
            PDO::PARAM_INT
        );

        $stmt->execute();

        $byDay = [];

        foreach (
            $stmt->fetchAll()
            as $row
        ) {
            $byDay[$row['day']] =
                (float) $row['revenue'];
        }

        $result = [];

        for (
            $i = $days - 1;
            $i >= 0;
            $i--
        ) {
            $day =
                date(
                    'Y-m-d',
                    strtotime("-{$i} day")
                );

            $result[] = [
                'date' =>
                    $day,

                'revenue' =>
                    $byDay[$day] ?? 0.0,
            ];
        }

        return $result;
    }

    /**
     * @param 'day'|'month' $groupBy
     */
    public static function revenueByPeriod(
        string $from,
        string $to,
        string $groupBy = 'day'
    ): array {
        $format =
            $groupBy === 'month'
                ? '%Y-%m'
                : '%Y-%m-%d';

        $stmt =
            Database::connection()
                ->prepare(
                    "SELECT
                        DATE_FORMAT(
                            created_at,
                            :format
                        ) AS period,

                        COUNT(*) AS order_count,

                        SUM(total) AS revenue

                     FROM orders

                     WHERE status = 'paid'
                     AND created_at BETWEEN :from AND :to

                     GROUP BY period

                     ORDER BY period ASC"
                );

        $stmt->execute([
            'format' =>
                $format,

            'from' =>
                $from . ' 00:00:00',

            'to' =>
                $to . ' 23:59:59',
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Profit = revenue collected − COGS
     * at current product cost price.
     *
     * Order items don't snapshot historical cost,
     * so this is an approximation if cost prices
     * have changed since the sale.
     */
    public static function profitByPeriod(
        string $from,
        string $to
    ): array {
        $stmt =
            Database::connection()
                ->prepare(
                    "SELECT
                        DATE(o.created_at) AS day,

                        SUM(oi.subtotal) AS revenue,

                        SUM(
                            oi.quantity
                            * p.cost_price
                        ) AS cost

                     FROM orders o

                     JOIN order_items oi
                        ON oi.order_id = o.id

                     JOIN products p
                        ON p.id = oi.product_id

                     WHERE o.status = 'paid'
                     AND o.created_at BETWEEN :from AND :to

                     GROUP BY DATE(o.created_at)

                     ORDER BY day ASC"
                );

        $stmt->execute([
            'from' =>
                $from . ' 00:00:00',

            'to' =>
                $to . ' 23:59:59',
        ]);

        $rows =
            $stmt->fetchAll();

        foreach ($rows as &$row) {
            $row['profit'] =
                (float) $row['revenue']
                - (float) $row['cost'];
        }

        return $rows;
    }

    public static function createFromCustomer(
        array $payload,
        int $userId
    ): array {
        return Database::transaction(
            function (PDO $pdo) use (
                $payload,
                $userId
            ) {
                /*
                 * 1. Tìm hồ sơ customer gắn với
                 *    tài khoản đăng nhập.
                 */
                $customerStmt =
                    $pdo->prepare(
                        'SELECT id
                         FROM customers
                         WHERE user_id = :user_id
                         LIMIT 1
                         FOR UPDATE'
                    );

                $customerStmt->execute([
                    'user_id' =>
                        $userId,
                ]);

                $customerId =
                    $customerStmt->fetchColumn();

                if (!$customerId) {
                    throw new \RuntimeException(
                        'Tài khoản khách hàng chưa có hồ sơ khách hàng.'
                    );
                }

                /*
                 * 2. Validate thông tin người nhận.
                 */
                $receiverName =
                    trim(
                        (string) (
                            $payload['receiver_name']
                            ?? ''
                        )
                    );

                $receiverPhone =
                    trim(
                        (string) (
                            $payload['receiver_phone']
                            ?? ''
                        )
                    );

                $receiverEmail =
                    trim(
                        (string) (
                            $payload['receiver_email']
                            ?? ''
                        )
                    );

                $shippingAddress =
                    trim(
                        (string) (
                            $payload['shipping_address']
                            ?? ''
                        )
                    );

                $orderNote =
                    trim(
                        (string) (
                            $payload['note']
                            ?? ''
                        )
                    );

                if (
                    mb_strlen(
                        $receiverName
                    ) < 2
                    ||
                    mb_strlen(
                        $receiverName
                    ) > 120
                ) {
                    throw new \RuntimeException(
                        'Họ tên người nhận không hợp lệ.'
                    );
                }

                if (
                    !preg_match(
                        '/^[0-9+().\-\s]{7,30}$/',
                        $receiverPhone
                    )
                ) {
                    throw new \RuntimeException(
                        'Số điện thoại người nhận không hợp lệ.'
                    );
                }

                if (
                    $receiverEmail !== ''
                    &&
                    !filter_var(
                        $receiverEmail,
                        FILTER_VALIDATE_EMAIL
                    )
                ) {
                    throw new \RuntimeException(
                        'Email người nhận không hợp lệ.'
                    );
                }

                if (
                    $shippingAddress === ''
                ) {
                    throw new \RuntimeException(
                        'Vui lòng nhập địa chỉ giao hàng.'
                    );
                }

                if (
                    mb_strlen(
                        $shippingAddress
                    ) > 500
                ) {
                    throw new \RuntimeException(
                        'Địa chỉ giao hàng quá dài.'
                    );
                }

                if (
                    mb_strlen(
                        $orderNote
                    ) > 1000
                ) {
                    throw new \RuntimeException(
                        'Ghi chú đơn hàng quá dài.'
                    );
                }

                /*
                 * 3. Validate phương thức
                 *    thanh toán.
                 */
                $paymentMethod =
                    (string) (
                        $payload['payment_method']
                        ?? 'cod'
                    );

                if (
                    !in_array(
                        $paymentMethod,
                        ['cod', 'online'],
                        true
                    )
                ) {
                    throw new \RuntimeException(
                        'Phương thức thanh toán không hợp lệ.'
                    );
                }

                $dbPaymentMethod =
                    (
                        $paymentMethod === 'online'
                            ? 'transfer'
                            : 'cash'
                    );

                /*
                 * 4. Nếu thanh toán online thì chỉ
                 *    tiếp nhận thông tin định danh
                 *    tài khoản ngân hàng.
                 *
                 * Không lưu mật khẩu ngân hàng,
                 * PIN, OTP, CVV...
                 */
                $bankName = '';
                $bankAccount = '';
                $bankHolder = '';

                if (
                    $paymentMethod === 'online'
                ) {
                    $bankName =
                        trim(
                            (string) (
                                $payload['bank_name']
                                ?? ''
                            )
                        );

                    $bankAccount =
                        trim(
                            (string) (
                                $payload['bank_account']
                                ?? ''
                            )
                        );

                    $bankHolder =
                        trim(
                            (string) (
                                $payload['bank_holder']
                                ?? ''
                            )
                        );

                    if (
                        $bankName === ''
                    ) {
                        throw new \RuntimeException(
                            'Vui lòng nhập tên ngân hàng.'
                        );
                    }

                    if (
                        !preg_match(
                            '/^[0-9\s]{6,50}$/',
                            $bankAccount
                        )
                    ) {
                        throw new \RuntimeException(
                            'Số tài khoản ngân hàng không hợp lệ.'
                        );
                    }

                    if (
                        mb_strlen(
                            $bankHolder
                        ) < 2
                        ||
                        mb_strlen(
                            $bankHolder
                        ) > 150
                    ) {
                        throw new \RuntimeException(
                            'Tên chủ tài khoản ngân hàng không hợp lệ.'
                        );
                    }
                }

                /*
                 * 5. Kiểm tra giỏ hàng.
                 */
                $items =
                    $payload['items']
                    ?? [];

                if (
                    empty($items)
                    || !is_array($items)
                ) {
                    throw new \RuntimeException(
                        'Đơn hàng chưa có sản phẩm.'
                    );
                }

                /*
                 * 6. Gộp các product_id trùng nhau
                 *    để tránh kiểm tra tồn kho
                 *    nhiều lần.
                 */
                $aggregated = [];

                foreach (
                    $items
                    as $item
                ) {
                    $productId =
                        (int) (
                            $item['product_id']
                            ?? 0
                        );

                    $qty =
                        (int) (
                            $item['quantity']
                            ?? 0
                        );

                    if (
                        $productId <= 0
                        || $qty <= 0
                    ) {
                        throw new \RuntimeException(
                            'Sản phẩm hoặc số lượng không hợp lệ.'
                        );
                    }

                    if (
                        !isset(
                            $aggregated[$productId]
                        )
                    ) {
                        $aggregated[$productId] =
                            0;
                    }

                    $aggregated[$productId] +=
                        $qty;
                }

                /*
                 * 7. Khóa tồn kho + lấy giá bán
                 *    chuẩn từ DB.
                 *
                 * Chưa trừ tồn kho tại bước tạo đơn.
                 * Chỉ kiểm tra đủ hàng.
                 */
                $subtotal = 0.0;
                $preparedItems = [];

                foreach (
                    $aggregated
                    as $productId => $qty
                ) {
                    $inventory =
                        Inventory::lockForUpdate(
                            $pdo,
                            (int) $productId
                        );

                    if (
                        $inventory === null
                    ) {
                        throw new \RuntimeException(
                            "Sản phẩm #{$productId} không tồn tại trong kho."
                        );
                    }

                    $availableQty =
                        (int) $inventory['quantity'];

                    if (
                        $availableQty
                        < $qty
                    ) {
                        $productName =
                            self::productName(
                                $pdo,
                                (int) $productId
                            );

                        throw new \RuntimeException(
                            "Không đủ hàng: \"{$productName}\" chỉ còn "
                            . $availableQty
                            . " nhưng cần "
                            . $qty
                            . "."
                        );
                    }

                    $productStmt =
                        $pdo->prepare(
                            'SELECT
                                id,
                                name,
                                sell_price

                             FROM products

                             WHERE id = :id
                             AND status = "active"
                             AND deleted_at IS NULL

                             LIMIT 1'
                        );

                    $productStmt->execute([
                        'id' =>
                            (int) $productId,
                    ]);

                    $product =
                        $productStmt->fetch();

                    if (!$product) {
                        throw new \RuntimeException(
                            "Sản phẩm #{$productId} không còn bán."
                        );
                    }

                    $unitPrice =
                        (float) $product['sell_price'];

                    $lineSubtotal =
                        $unitPrice
                        * $qty;

                    $subtotal +=
                        $lineSubtotal;

                    $preparedItems[] = [
                        'product_id' =>
                            (int) $productId,

                        'quantity' =>
                            $qty,

                        'unit_price' =>
                            $unitPrice,

                        'discount' =>
                            0,

                        'subtotal' =>
                            $lineSubtotal,
                    ];
                }

                /*
                 * 8. Tổng đơn.
                 */
                $total =
                    $subtotal;

                /*
                 * 9. Tạo nội dung note để giữ
                 *    thông tin người nhận trong schema
                 *    hiện tại.
                 */
                $noteLines = [
                    'Đặt hàng trực tuyến',

                    'Người nhận: '
                        . $receiverName,

                    'Điện thoại: '
                        . $receiverPhone,

                    'Email: '
                        . (
                            $receiverEmail !== ''
                                ? $receiverEmail
                                : 'Không cung cấp'
                        ),

                    'Địa chỉ giao hàng: '
                        . $shippingAddress,

                    'Thanh toán: '
                        . (
                            $paymentMethod === 'cod'
                                ? 'COD'
                                : 'Thanh toán online'
                        ),
                ];

                if (
                    $paymentMethod === 'online'
                ) {
                    /*
                     * Chỉ lưu 4 số cuối tài khoản.
                     */
                    $normalizedBankAccount =
                        preg_replace(
                            '/\s+/',
                            '',
                            $bankAccount
                        );

                    $last4 =
                        substr(
                            $normalizedBankAccount,
                            -4
                        );

                    $noteLines[] =
                        'Ngân hàng: '
                        . $bankName
                        . ' / ****'
                        . $last4
                        . ' / '
                        . $bankHolder;
                }

                if (
                    $orderNote !== ''
                ) {
                    $noteLines[] =
                        'Ghi chú: '
                        . $orderNote;
                }

                $finalNote =
                    implode(
                        PHP_EOL,
                        $noteLines
                    );

                /*
                 * 10. Tạo mã đơn.
                 */
                $code =
                    generate_order_code();

                /*
                 * 11. Tạo order ở trạng thái
                 *     pending.
                 *
                 * customer_id = hồ sơ người mua
                 * user_id      = NULL vì đây không
                 *                phải đơn POS
                 * paid_amount  = 0 vì chưa xác nhận
                 *                thanh toán
                 */
                $orderStmt =
                    $pdo->prepare(
                        'INSERT INTO orders (
                            code,
                            customer_id,
                            user_id,
                            subtotal,
                            discount,
                            tax,
                            total,
                            paid_amount,
                            payment_method,
                            status,
                            note,
                            created_at
                        )

                        VALUES (
                            :code,
                            :customer_id,
                            NULL,
                            :subtotal,
                            0,
                            0,
                            :total,
                            0,
                            :payment_method,
                            "pending",
                            :note,
                            NOW()
                        )'
                    );

                $orderStmt->execute([
                    'code' =>
                        $code,

                    'customer_id' =>
                        (int) $customerId,

                    'subtotal' =>
                        $subtotal,

                    'total' =>
                        $total,

                    'payment_method' =>
                        $dbPaymentMethod,

                    'note' =>
                        $finalNote,
                ]);

                $orderId =
                    (int) $pdo->lastInsertId();

                /*
                 * 12. Tạo order_items.
                 */
                $itemStmt =
                    $pdo->prepare(
                        'INSERT INTO order_items (
                            order_id,
                            product_id,
                            quantity,
                            unit_price,
                            discount,
                            subtotal
                        )

                        VALUES (
                            :order_id,
                            :product_id,
                            :quantity,
                            :unit_price,
                            :discount,
                            :subtotal
                        )'
                    );

                foreach (
                    $preparedItems
                    as $line
                ) {
                    $itemStmt->execute([
                        'order_id' =>
                            $orderId,

                        'product_id' =>
                            $line['product_id'],

                        'quantity' =>
                            $line['quantity'],

                        'unit_price' =>
                            $line['unit_price'],

                        'discount' =>
                            $line['discount'],

                        'subtotal' =>
                            $line['subtotal'],
                    ]);
                }

                /*
                 * Không:
                 *
                 * - Inventory::adjustQuantity()
                 * - StockMovement::record()
                 * - Customer::applySpending()
                 *
                 * ở bước tạo đơn pending.
                 */
                return self::find(
                    $orderId,
                    $pdo
                );
            }
        );
    }
}