<?php
declare(strict_types=1);

namespace App\Models;

use App\Database;

final class Hero
{
    public static function active(): ?array
    {
        return Database::instance()->fetch('SELECT * FROM hero WHERE is_active = 1 ORDER BY id DESC LIMIT 1');
    }

    public static function find(int $id): ?array
    {
        return Database::instance()->fetch('SELECT * FROM hero WHERE id = :id', ['id' => $id]);
    }

    public static function all(): array
    {
        return Database::instance()->fetchAll('SELECT * FROM hero ORDER BY id DESC');
    }

    public static function create(array $data): int
    {
        return Database::instance()->insert('hero', $data);
    }

    public static function update(int $id, array $data): void
    {
        Database::instance()->update('hero', $data, ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        Database::instance()->delete('hero', ['id' => $id]);
    }
}
