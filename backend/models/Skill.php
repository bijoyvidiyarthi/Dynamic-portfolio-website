<?php
declare(strict_types=1);

namespace App\Models;

use App\Database;

final class Skill
{
    public static function all(): array
    {
        return Database::instance()->fetchAll('SELECT * FROM skills ORDER BY sort_order ASC, id ASC');
    }

    public static function find(int $id): ?array
    {
        return Database::instance()->fetch('SELECT * FROM skills WHERE id = :id', ['id' => $id]);
    }

    public static function create(array $data): int
    {
        return Database::instance()->insert('skills', $data);
    }

    public static function update(int $id, array $data): void
    {
        Database::instance()->update('skills', $data, ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        Database::instance()->delete('skills', ['id' => $id]);
    }
}
