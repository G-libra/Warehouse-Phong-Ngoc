<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Supplier
{
    public static function paginate(string $search = '', int $page = 1, int $perPage = 20): array
    {
        $offset = max(0, ($page - 1) * $perPage);
        $where = '';
        $params = [];
        if ($search !== '') {
            $where = 'WHERE name LIKE :search OR phone LIKE :search';
            $params['search'] = "%{$search}%";
        }

        $stmt = Database::connection()->prepare("SELECT * FROM suppliers {$where} ORDER BY name ASC LIMIT :limit OFFSET :offset");
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue('limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        $countStmt = Database::connection()->prepare("SELECT COUNT(*) FROM suppliers {$where}");
        foreach ($params as $k => $v) {
            $countStmt->bindValue($k, $v);
        }
        $countStmt->execute();
        $total = (int) $countStmt->fetchColumn();

        return ['data' => $rows, 'total' => $total, 'page' => $page, 'per_page' => $perPage];
    }

    public static function all(): array
    {
        return Database::connection()->query("SELECT * FROM suppliers WHERE status = 'active' ORDER BY name ASC")->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM suppliers WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function findByName(string $name): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM suppliers WHERE name = :name LIMIT 1');
        $stmt->execute(['name' => $name]);
        return $stmt->fetch() ?: null;
    }

    /** Recent stock-in movements sourced from this supplier's products. */
    public static function purchaseHistory(int $supplierId, int $limit = 50): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT sm.*, p.name AS product_name, p.sku
             FROM stock_movements sm
             JOIN products p ON p.id = sm.product_id
             WHERE p.supplier_id = :supplier_id AND sm.type = 'IN'
             ORDER BY sm.created_at DESC
             LIMIT :limit"
        );
        $stmt->bindValue('supplier_id', $supplierId, \PDO::PARAM_INT);
        $stmt->bindValue('limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO suppliers (name, phone, email, address, tax_code, note, status)
             VALUES (:name, :phone, :email, :address, :tax_code, :note, :status)'
        );
        $stmt->execute([
            'name'     => $data['name'],
            'phone'    => $data['phone'] ?? null,
            'email'    => $data['email'] ?? null,
            'address'  => $data['address'] ?? null,
            'tax_code' => $data['tax_code'] ?? null,
            'note'     => $data['note'] ?? null,
            'status'   => $data['status'] ?? 'active',
        ]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        Database::connection()->prepare(
            'UPDATE suppliers SET name=:name, phone=:phone, email=:email, address=:address,
             tax_code=:tax_code, note=:note, status=:status WHERE id=:id'
        )->execute([
            'id'       => $id,
            'name'     => $data['name'],
            'phone'    => $data['phone'] ?? null,
            'email'    => $data['email'] ?? null,
            'address'  => $data['address'] ?? null,
            'tax_code' => $data['tax_code'] ?? null,
            'note'     => $data['note'] ?? null,
            'status'   => $data['status'] ?? 'active',
        ]);
    }

    public static function delete(int $id): void
    {
        Database::connection()->prepare('DELETE FROM suppliers WHERE id = :id')->execute(['id' => $id]);
    }
}
