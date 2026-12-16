<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class StockMovement
{
    /**
     * @param array{from?:string,to?:string,type?:string,product_id?:int} $filters
     */
    public static function paginate(array $filters = [], int $page = 1, int $perPage = 30): array
    {
        [$where, $params] = self::buildWhere($filters);
        $offset = max(0, ($page - 1) * $perPage);

        $sql = "SELECT sm.*, p.sku, p.name AS product_name, p.unit, u.full_name AS user_name
                FROM stock_movements sm
                JOIN products p ON p.id = sm.product_id
                LEFT JOIN users u ON u.id = sm.user_id
                {$where}
                ORDER BY sm.created_at DESC
                LIMIT :limit OFFSET :offset";

        $stmt = Database::connection()->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        $countStmt = Database::connection()->prepare("SELECT COUNT(*) FROM stock_movements sm JOIN products p ON p.id = sm.product_id {$where}");
        foreach ($params as $k => $v) {
            $countStmt->bindValue($k, $v);
        }
        $countStmt->execute();
        $total = (int) $countStmt->fetchColumn();

        return ['data' => $rows, 'total' => $total, 'page' => $page, 'per_page' => $perPage];
    }

    private static function buildWhere(array $filters): array
    {
        $conditions = [];
        $params = [];

        if (!empty($filters['from'])) {
            $conditions[] = 'sm.created_at >= :from';
            $params['from'] = $filters['from'] . ' 00:00:00';
        }
        if (!empty($filters['to'])) {
            $conditions[] = 'sm.created_at <= :to';
            $params['to'] = $filters['to'] . ' 23:59:59';
        }
        if (!empty($filters['type'])) {
            $conditions[] = 'sm.type = :type';
            $params['type'] = $filters['type'];
        }
        if (!empty($filters['product_id'])) {
            $conditions[] = 'sm.product_id = :product_id';
            $params['product_id'] = (int) $filters['product_id'];
        }

        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
        return [$where, $params];
    }

    /** Insert one movement row. Pass an existing PDO to run inside a caller's transaction. */
    public static function record(PDO $pdo, array $data): int
    {
        $stmt = $pdo->prepare(
            'INSERT INTO stock_movements (product_id, type, quantity, unit_cost, ref_code, reason, note, user_id, created_at)
             VALUES (:product_id, :type, :quantity, :unit_cost, :ref_code, :reason, :note, :user_id, NOW())'
        );
        $stmt->execute([
            'product_id' => $data['product_id'],
            'type'       => $data['type'],
            'quantity'   => $data['quantity'],
            'unit_cost'  => $data['unit_cost'] ?? null,
            'ref_code'   => $data['ref_code'] ?? null,
            'reason'     => $data['reason'] ?? null,
            'note'       => $data['note'] ?? null,
            'user_id'    => $data['user_id'] ?? null,
        ]);
        return (int) $pdo->lastInsertId();
    }
}
