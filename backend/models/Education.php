<?php
declare(strict_types=1);

namespace App\Models;

use App\Database;

final class Education
{
    public static function all(): array
    {
        return Database::instance()->fetchAll('SELECT * FROM education ORDER BY sort_order ASC, id ASC');
    }

    public static function find(int $id): ?array
    {
        return Database::instance()->fetch('SELECT * FROM education WHERE id = :id', ['id' => $id]);
    }

    public static function create(array $data): int { return Database::instance()->insert('education', $data); }
    public static function update(int $id, array $data): void { Database::instance()->update('education', $data, ['id' => $id]); }
    public static function delete(int $id): void { Database::instance()->delete('education', ['id' => $id]); }
}
