<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;
use InvalidArgumentException;

final class Customer
{
    private const POINTS_PER_VND = 10000; // 1 điểm / 10.000đ chi tiêu

    public static function paginate(
        string $search = '',
        int $page = 1,
        int $perPage = 20
    ): array {
        $offset = max(0, ($page - 1) * $perPage);
        $where = '';
        $params = [];

        if ($search !== '') {
            $where = 'WHERE name LIKE :search_name OR phone LIKE :search_phone';

            $searchValue = "%{$search}%";

            $params['search_name'] = $searchValue;
            $params['search_phone'] = $searchValue;
        }

        $stmt = Database::connection()->prepare(
            "SELECT *
             FROM customers
             {$where}
             ORDER BY created_at DESC
             LIMIT :limit OFFSET :offset"
        );

        foreach ($params as $key => $value) {
            $stmt->bindValue(
                $key,
                $value,
                PDO::PARAM_STR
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

        $rows = $stmt->fetchAll();

        $countStmt = Database::connection()->prepare(
            "SELECT COUNT(*)
             FROM customers
             {$where}"
        );

        foreach ($params as $key => $value) {
            $countStmt->bindValue(
                $key,
                $value,
                PDO::PARAM_STR
            );
        }

        $countStmt->execute();

        $total = (int) $countStmt->fetchColumn();

        return [
            'data' => $rows,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
        ];
    }

    public static function all(): array
    {
        return Database::connection()
            ->query(
                'SELECT *
                 FROM customers
                 ORDER BY name ASC'
            )
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT *
             FROM customers
             WHERE id = :id'
        );

        $stmt->execute([
            'id' => $id,
        ]);

        return $stmt->fetch() ?: null;
    }

    /**
     * Tìm hồ sơ khách hàng gắn với tài khoản đăng nhập.
     *
     * Quan hệ:
     * users.id -> customers.user_id
     */
    public static function findByUserId(int $userId): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT *
             FROM customers
             WHERE user_id = :user_id
             LIMIT 1'
        );

        $stmt->execute([
            'user_id' => $userId,
        ]);

        return $stmt->fetch() ?: null;
    }

    /**
     * Tạo hồ sơ khách hàng cho một tài khoản customer.
     *
     * Không tạo trùng nếu tài khoản đã có hồ sơ.
     */
    public static function createForUser(
        int $userId,
        array $data
    ): int {
        if ($userId <= 0) {
            throw new InvalidArgumentException(
                'ID tài khoản khách hàng không hợp lệ.'
            );
        }

        $existing = self::findByUserId($userId);

        if ($existing) {
            return (int) $existing['id'];
        }

        $name = trim(
            (string) (
                $data['full_name']
                ?? $data['name']
                ?? ''
            )
        );

        if ($name === '') {
            throw new InvalidArgumentException(
                'Họ tên khách hàng không được để trống.'
            );
        }

        $stmt = Database::connection()->prepare(
            'INSERT INTO customers (
                user_id,
                name,
                phone,
                email,
                address
            ) VALUES (
                :user_id,
                :name,
                :phone,
                :email,
                :address
            )'
        );

        $stmt->execute([
            'user_id' => $userId,
            'name' => $name,
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'address' => $data['address'] ?? null,
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    /**
     * Gắn một tài khoản đăng nhập vào hồ sơ customer có sẵn.
     *
     * Dùng cho dữ liệu customer đã tồn tại trước khi hệ thống
     * có quan hệ users -> customers.
     */
    public static function linkUser(
        int $customerId,
        int $userId
    ): void {
        if ($customerId <= 0 || $userId <= 0) {
            throw new InvalidArgumentException(
                'ID customer hoặc user không hợp lệ.'
            );
        }

        $stmt = Database::connection()->prepare(
            'UPDATE customers
             SET user_id = :user_id
             WHERE id = :customer_id'
        );

        $stmt->execute([
            'customer_id' => $customerId,
            'user_id' => $userId,
        ]);
    }

    public static function orderHistory(int $customerId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT *
             FROM orders
             WHERE customer_id = :id
             ORDER BY created_at DESC'
        );

        $stmt->execute([
            'id' => $customerId,
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Tạo customer thông thường từ màn hình quản lý khách hàng.
     *
     * Giữ nguyên flow cũ:
     * - khách vãng lai có thể không có user_id
     * - customer tạo từ back-office vẫn hoạt động
     */
    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO customers (
                name,
                phone,
                email,
                address
            ) VALUES (
                :name,
                :phone,
                :email,
                :address
            )'
        );

        $stmt->execute([
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'address' => $data['address'] ?? null,
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    public static function update(
        int $id,
        array $data
    ): void {
        Database::connection()->prepare(
            'UPDATE customers
             SET
                name = :name,
                phone = :phone,
                email = :email,
                address = :address
             WHERE id = :id'
        )->execute([
            'id' => $id,
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'address' => $data['address'] ?? null,
        ]);
    }

    public static function delete(int $id): void
    {
        Database::connection()
            ->prepare(
                'DELETE
                 FROM customers
                 WHERE id = :id'
            )
            ->execute([
                'id' => $id,
            ]);
    }

    /**
     * Called after an order is marked paid.
     *
     * $netAmount can be negative for a refund.
     */
    public static function applySpending(
        int $customerId,
        float $netAmount
    ): void {
        $pointsDelta = intdiv(
            (int) round($netAmount),
            self::POINTS_PER_VND
        );

        Database::connection()->prepare(
            'UPDATE customers
             SET
                total_spent = total_spent + :amount,
                loyalty_points = GREATEST(
                    0,
                    loyalty_points + :points
                )
             WHERE id = :id'
        )->execute([
            'id' => $customerId,
            'amount' => $netAmount,
            'points' => $pointsDelta,
        ]);
    }
}