<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Category
{
    public static function all(): array
    {
        return Database::connection()
            ->query('SELECT * FROM categories ORDER BY name ASC')
            ->fetchAll();
    }

    /** Categories with how many active products they hold — used in the filter sidebar. */
    public static function allWithProductCount(): array
    {
        return Database::connection()->query(
            'SELECT c.*, COUNT(p.id) AS product_count
             FROM categories c
             LEFT JOIN products p ON p.category_id = c.id AND p.deleted_at IS NULL
             GROUP BY c.id
             ORDER BY c.name ASC'
        )->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM categories WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function findByName(string $name): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM categories WHERE name = :name LIMIT 1');
        $stmt->execute(['name' => $name]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO categories (name, slug, parent_id, description) VALUES (:name, :slug, :parent_id, :description)'
        );
        $stmt->execute([
            'name'        => $data['name'],
            'slug'        => $data['slug'],
            'parent_id'   => $data['parent_id'] ?? null,
            'description' => $data['description'] ?? null,
        ]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        Database::connection()->prepare(
            'UPDATE categories SET name = :name, slug = :slug, parent_id = :parent_id, description = :description WHERE id = :id'
        )->execute([
            'id'          => $id,
            'name'        => $data['name'],
            'slug'        => $data['slug'],
            'parent_id'   => $data['parent_id'] ?? null,
            'description' => $data['description'] ?? null,
        ]);
    }

    public static function delete(int $id): void
    {
        Database::connection()->prepare('DELETE FROM categories WHERE id = :id')->execute(['id' => $id]);
    }
}
