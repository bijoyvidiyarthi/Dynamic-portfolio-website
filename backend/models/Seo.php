<?php
declare(strict_types=1);

namespace App\Models;

use App\Database;

final class Seo
{
    public static function all(): array
    {
        return Database::instance()->fetchAll('SELECT * FROM seo_settings ORDER BY page_key ASC');
    }

    public static function find(int $id): ?array
    {
        return Database::instance()->fetch('SELECT * FROM seo_settings WHERE id = :id', ['id' => $id]);
    }

    public static function findByKey(string $key): ?array
    {
        return Database::instance()->fetch('SELECT * FROM seo_settings WHERE page_key = :k', ['k' => $key]);
    }

    public static function create(array $data): int { return Database::instance()->insert('seo_settings', $data); }
    public static function update(int $id, array $data): void { Database::instance()->update('seo_settings', $data, ['id' => $id]); }
    public static function delete(int $id): void { Database::instance()->delete('seo_settings', ['id' => $id]); }
}
