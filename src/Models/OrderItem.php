<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class OrderItem
{
    /** All line items for one order, joined with product name/sku/unit for display & printing. */
    public static function forOrder(int $orderId, ?PDO $pdo = null): array
    {
        $pdo ??= Database::connection();
        $stmt = $pdo->prepare(
            'SELECT oi.*, p.name AS product_name, p.sku, p.unit
             FROM order_items oi
             JOIN products p ON p.id = oi.product_id
             WHERE oi.order_id = :id
             ORDER BY oi.id ASC'
        );
        $stmt->execute(['id' => $orderId]);
        return $stmt->fetchAll();
    }

    /** How many units of this product have ever been sold on paid orders. */
    public static function totalSoldForProduct(int $productId): int
    {
        $stmt = Database::connection()->prepare(
            "SELECT COALESCE(SUM(oi.quantity), 0)
             FROM order_items oi
             JOIN orders o ON o.id = oi.order_id
             WHERE oi.product_id = :product_id AND o.status = 'paid'"
        );
        $stmt->execute(['product_id' => $productId]);
        return (int) $stmt->fetchColumn();
    }
}
