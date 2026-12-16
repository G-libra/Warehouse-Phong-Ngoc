<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class Inventory
{
    public static function all(string $search = ''): array
    {
        $where = '';
        $params = [];
        if ($search !== '') {
            $searchValue = '%' . trim($search) . '%';

            $where = 'WHERE (
                p.name LIKE :search_name
                OR p.sku LIKE :search_sku
            )';

            $params['search_name'] = $searchValue;
            $params['search_sku'] = $searchValue;
        }

        $stmt = Database::connection()->prepare(
            "SELECT i.*, p.sku, p.name, p.unit, p.image_url, c.name AS category_name
             FROM inventory i
             JOIN products p ON p.id = i.product_id AND p.deleted_at IS NULL
             LEFT JOIN categories c ON c.id = p.category_id
             {$where}
             ORDER BY p.name ASC"
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function lowStock(): array
    {
        return Database::connection()->query(
            "SELECT i.*, p.sku, p.name, p.unit, p.image_url
             FROM inventory i
             JOIN products p ON p.id = i.product_id AND p.deleted_at IS NULL AND p.status = 'active'
             WHERE i.quantity < i.min_stock
             ORDER BY (i.min_stock - i.quantity) DESC"
        )->fetchAll();
    }

    public static function lowStockCount(): int
    {
        return (int) Database::connection()->query(
            "SELECT COUNT(*) FROM inventory i
             JOIN products p ON p.id = i.product_id AND p.deleted_at IS NULL AND p.status = 'active'
             WHERE i.quantity < i.min_stock"
        )->fetchColumn();
    }

    public static function findByProduct(int $productId): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM inventory WHERE product_id = :id');
        $stmt->execute(['id' => $productId]);
        return $stmt->fetch() ?: null;
    }

    /** Total stock value at cost price, for the inventory valuation report. */
    public static function totalStockValue(): float
    {
        return (float) Database::connection()->query(
            'SELECT COALESCE(SUM(i.quantity * p.cost_price), 0) FROM inventory i JOIN products p ON p.id = i.product_id'
        )->fetchColumn();
    }

    /**
     * Locks the inventory row (SELECT ... FOR UPDATE) inside an existing transaction
     * so two simultaneous sales of the same product can't both pass a stock check.
     */
    public static function lockForUpdate(PDO $pdo, int $productId): ?array
    {
        $stmt = $pdo->prepare('SELECT * FROM inventory WHERE product_id = :id FOR UPDATE');
        $stmt->execute(['id' => $productId]);
        return $stmt->fetch() ?: null;
    }

    /** $delta can be negative (OUT) or positive (IN/ADJUST-up). Must run inside a transaction. */
    public static function adjustQuantity(PDO $pdo, int $productId, int $delta): void
    {
        $pdo->prepare('UPDATE inventory SET quantity = quantity + :delta WHERE product_id = :id')
            ->execute(['delta' => $delta, 'id' => $productId]);
    }

    /** Used by the "kiểm kê" (stocktake) screen: sets an absolute quantity, not a delta. */
    public static function setQuantity(PDO $pdo, int $productId, int $newQuantity): void
    {
        $pdo->prepare('UPDATE inventory SET quantity = :qty WHERE product_id = :id')
            ->execute(['qty' => $newQuantity, 'id' => $productId]);
    }
}
