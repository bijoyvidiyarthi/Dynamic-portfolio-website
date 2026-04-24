<?php
declare(strict_types=1);

namespace App\Models;

use App\Database;

final class Project
{
    public static function all(?string $category = null): array
    {
        if ($category !== null && $category !== '' && $category !== 'all') {
            return Database::instance()->fetchAll(
                'SELECT * FROM projects WHERE category = :c ORDER BY sort_order ASC, id DESC',
                ['c' => $category]
            );
        }
        return Database::instance()->fetchAll('SELECT * FROM projects ORDER BY sort_order ASC, id DESC');
    }

    public static function featured(int $limit = 6): array
    {
        return Database::instance()->fetchAll(
            'SELECT * FROM projects WHERE is_featured = 1 ORDER BY sort_order ASC, id DESC LIMIT ' . (int)$limit
        );
    }

    public static function find(int $id): ?array
    {
        return Database::instance()->fetch('SELECT * FROM projects WHERE id = :id', ['id' => $id]);
    }

    public static function findBySlug(string $slug): ?array
    {
        return Database::instance()->fetch('SELECT * FROM projects WHERE slug = :s', ['s' => $slug]);
    }

    public static function categories(): array
    {
        $rows = Database::instance()->fetchAll(
            'SELECT category, COUNT(*) AS cnt FROM projects GROUP BY category ORDER BY category ASC'
        );
        return array_map(fn ($r) => ['name' => $r['category'], 'count' => (int)$r['cnt']], $rows);
    }

    public static function create(array $data): int
    {
        return Database::instance()->insert('projects', $data);
    }

    public static function update(int $id, array $data): void
    {
        Database::instance()->update('projects', $data, ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        Database::instance()->delete('projects', ['id' => $id]);
    }
}
