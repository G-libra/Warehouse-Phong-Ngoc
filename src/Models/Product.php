<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class Product
{
    /**
     * @param array{search?:string,category_id?:int,status?:string} $filters
     */
    public static function paginate(array $filters = [], int $page = 1, int $perPage = 20): array
    {
        [$where, $params] = self::buildWhere($filters);

        $sql = "SELECT p.*, c.name AS category_name, s.name AS supplier_name,
                        i.quantity, i.min_stock, i.max_stock, i.location
                 FROM products p
                 LEFT JOIN categories c ON c.id = p.category_id
                 LEFT JOIN suppliers s ON s.id = p.supplier_id
                 LEFT JOIN inventory i ON i.product_id = p.id
                 {$where}
                 ORDER BY p.created_at DESC
                 LIMIT :limit OFFSET :offset";

        $offset = max(0, ($page - 1) * $perPage);
        $stmt = Database::connection()->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        $countSql = "SELECT COUNT(*) FROM products p LEFT JOIN inventory i ON i.product_id = p.id {$where}";
        $countStmt = Database::connection()->prepare($countSql);
        foreach ($params as $k => $v) {
            $countStmt->bindValue($k, $v);
        }
        $countStmt->execute();
        $total = (int) $countStmt->fetchColumn();

        return ['data' => $rows, 'total' => $total, 'page' => $page, 'per_page' => $perPage];
    }

    private static function buildWhere(array $filters): array
    {
        $conditions = ['p.deleted_at IS NULL'];
        $params = [];

        if (!empty($filters['search'])) {
            $conditions[] = '(
                p.name LIKE :search_name
                OR p.sku LIKE :search_sku
                OR p.barcode LIKE :search_barcode
            )';

            $searchValue = '%' . $filters['search'] . '%';

            $params['search_name'] = $searchValue;
            $params['search_sku'] = $searchValue;
            $params['search_barcode'] = $searchValue;
        }
        if (!empty($filters['category_id'])) {
            $conditions[] = 'p.category_id = :category_id';
            $params['category_id'] = (int) $filters['category_id'];
        }
        if (!empty($filters['status'])) {
            $conditions[] = 'p.status = :status';
            $params['status'] = $filters['status'];
        }
        if (!empty($filters['low_stock'])) {
            $conditions[] = 'i.quantity < i.min_stock';
        }
        if (!empty($filters['in_stock'])) {
            $conditions[] = 'COALESCE(i.quantity, 0) > 0';
        }

        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
        // low_stock filter needs the inventory join present in caller's SQL; safe no-op for count-only queries without it
        return [$where, $params];
    }

    /** For the POS grid: active products with current stock, optionally filtered. */
    public static function forPos(string $search = '', ?int $categoryId = null): array
    {
        $conditions = ["p.deleted_at IS NULL", "p.status = 'active'"];
        $params = [];

        if ($search !== '') {
            $conditions[] = '(
                p.name LIKE :pos_search_name
                OR p.sku LIKE :pos_search_sku
                OR p.barcode = :pos_exact_barcode
            )';

            $searchValue = '%' . $search . '%';

            $params['pos_search_name'] = $searchValue;
            $params['pos_search_sku'] = $searchValue;
            $params['pos_exact_barcode'] = $search;
        }
        if ($categoryId) {
            $conditions[] = 'p.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }

        $sql = 'SELECT p.id, p.sku, p.barcode, p.name, p.sell_price, p.image_url, p.unit,
                       COALESCE(i.quantity, 0) AS quantity
                FROM products p
                LEFT JOIN inventory i ON i.product_id = p.id
                WHERE ' . implode(' AND ', $conditions) . '
                ORDER BY p.name ASC
                LIMIT 200';

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function findByBarcode(string $barcode): ?array
    {
        $stmt = Database::connection()->prepare(
            "SELECT p.*, COALESCE(i.quantity,0) AS quantity FROM products p
             LEFT JOIN inventory i ON i.product_id = p.id
             WHERE p.barcode = :barcode AND p.deleted_at IS NULL LIMIT 1"
        );
        $stmt->execute(['barcode' => $barcode]);
        return $stmt->fetch() ?: null;
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            "SELECT p.*, c.name AS category_name, s.name AS supplier_name,
                    i.quantity, i.min_stock, i.max_stock, i.location
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN suppliers s ON s.id = p.supplier_id
             LEFT JOIN inventory i ON i.product_id = p.id
             WHERE p.id = :id
                AND p.deleted_at IS NULL
             LIMIT 1"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function skuExists(string $sku, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM products WHERE sku = :sku';
        $params = ['sku' => $sku];
        if ($exceptId !== null) {
            $sql .= ' AND id != :id';
            $params['id'] = $exceptId;
        }
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function findBySku(string $sku): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM products WHERE sku = :sku LIMIT 1');
        $stmt->execute(['sku' => $sku]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): int
    {
        return Database::transaction(function (PDO $pdo) use ($data) {
            $stmt = $pdo->prepare(
                'INSERT INTO products (
                    sku,
                    barcode,
                    name,
                    category_id,
                    supplier_id,
                    unit,
                    cost_price,
                    sell_price,
                    image_url,
                    description,
                    status
                )
                VALUES (
                    :sku,
                    :barcode,
                    :name,
                    :category_id,
                    :supplier_id,
                    :unit,
                    :cost_price,
                    :sell_price,
                    :image_url,
                    :description,
                    :status
                )'
            );

            $stmt->execute([
                'sku'         => $data['sku'],
                'barcode'     => $data['barcode'] ?? null,
                'name'        => $data['name'],
                'category_id' => $data['category_id'] ?: null,
                'supplier_id' => $data['supplier_id'] ?: null,
                'unit'        => $data['unit'],
                'cost_price'  => $data['cost_price'],
                'sell_price'  => $data['sell_price'],
                'image_url'   => $data['image_url'] ?? null,
                'description' => $data['description'] ?? null,
                'status'      => $data['status'] ?? 'active',
            ]);

            $productId = (int) $pdo->lastInsertId();

            // Tạo dòng tồn kho ban đầu = 0.
            // Việc tăng tồn kho phải đi qua chức năng Nhập kho.
            $inventoryStmt = $pdo->prepare(
                'INSERT INTO inventory (
                    product_id,
                    quantity,
                    min_stock,
                    max_stock,
                    location
                )
                VALUES (
                    :product_id,
                    0,
                    :min_stock,
                    :max_stock,
                    :location
                )'
            );

            $inventoryStmt->execute([
                'product_id' => $productId,
                'min_stock'  => $data['min_stock'] ?? 0,
                'max_stock'  => $data['max_stock'] ?? 0,
                'location'   => $data['location'] ?? null,
            ]);

            return $productId;
        });
    }
    

    public static function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE products SET sku=:sku, barcode=:barcode, name=:name, category_id=:category_id,
             supplier_id=:supplier_id, unit=:unit, cost_price=:cost_price, sell_price=:sell_price,
             description=:description, status=:status' . (isset($data['image_url']) ? ', image_url=:image_url' : '') . '
             WHERE id=:id'
        );
        $params = [
            'id'          => $id,
            'sku'         => $data['sku'],
            'barcode'     => $data['barcode'] ?? null,
            'name'        => $data['name'],
            'category_id' => $data['category_id'] ?: null,
            'supplier_id' => $data['supplier_id'] ?: null,
            'unit'        => $data['unit'],
            'cost_price'  => $data['cost_price'],
            'sell_price'  => $data['sell_price'],
            'description' => $data['description'] ?? null,
            'status'      => $data['status'] ?? 'active',
        ];
        if (isset($data['image_url'])) {
            $params['image_url'] = $data['image_url'];
        }
        $stmt->execute($params);

        if (isset($data['min_stock']) || isset($data['max_stock']) || isset($data['location'])) {
            Database::connection()->prepare(
                'UPDATE inventory SET min_stock = :min_stock, max_stock = :max_stock, location = :location WHERE product_id = :id'
            )->execute([
                'id'        => $id,
                'min_stock' => $data['min_stock'] ?? 0,
                'max_stock' => $data['max_stock'] ?? 0,
                'location'  => $data['location'] ?? null,
            ]);
        }
    }

    public static function softDelete(int $id): void
    {
        Database::connection()->prepare(
            "UPDATE products SET deleted_at = NOW(), status = 'inactive' WHERE id = :id"
        )->execute(['id' => $id]);
    }

    public static function topSelling(string $from, string $to, int $limit = 5): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT p.id, p.name, p.sku, p.image_url, SUM(oi.quantity) AS total_qty,
                    SUM(oi.subtotal) AS total_revenue
             FROM order_items oi
             JOIN orders o ON o.id = oi.order_id
             JOIN products p ON p.id = oi.product_id
             WHERE o.status = "paid" AND o.created_at BETWEEN :from AND :to
             GROUP BY p.id
             ORDER BY total_qty DESC
             LIMIT :limit'
        );
        $stmt->bindValue('from', $from);
        $stmt->bindValue('to', $to);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function slowMoving(string $since, int $limit = 10): array
    {
        // Products with zero paid sales since $since, ranked by current stock value (highest first)
        $stmt = Database::connection()->prepare(
            'SELECT p.id, p.name, p.sku, i.quantity, (i.quantity * p.cost_price) AS stock_value
             FROM products p
             JOIN inventory i ON i.product_id = p.id
             WHERE p.deleted_at IS NULL AND p.status = "active"
               AND p.id NOT IN (
                   SELECT DISTINCT oi.product_id FROM order_items oi
                   JOIN orders o ON o.id = oi.order_id
                   WHERE o.status = "paid" AND o.created_at >= :since
               )
             ORDER BY stock_value DESC
             LIMIT :limit'
        );
        $stmt->bindValue('since', $since);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function totalCount(): int
    {
        return (int) Database::connection()
            ->query('SELECT COUNT(*) FROM products WHERE deleted_at IS NULL')
            ->fetchColumn();
    }
}
