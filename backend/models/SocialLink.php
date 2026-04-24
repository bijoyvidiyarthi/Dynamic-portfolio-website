<?php
declare(strict_types=1);

namespace App\Models;

use App\Database;

final class SocialLink
{
    public static function all(bool $onlyActive = false): array
    {
        $sql = 'SELECT * FROM social_links' . ($onlyActive ? ' WHERE is_active = 1' : '') . ' ORDER BY sort_order ASC, id ASC';
        return Database::instance()->fetchAll($sql);
    }

    public static function find(int $id): ?array
    {
        return Database::instance()->fetch('SELECT * FROM social_links WHERE id = :id', ['id' => $id]);
    }

    public static function create(array $data): int { return Database::instance()->insert('social_links', $data); }
    public static function update(int $id, array $data): void { Database::instance()->update('social_links', $data, ['id' => $id]); }
    public static function delete(int $id): void { Database::instance()->delete('social_links', ['id' => $id]); }
}
