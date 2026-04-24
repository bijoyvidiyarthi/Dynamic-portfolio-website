<?php
declare(strict_types=1);

namespace App\Models;

use App\Database;

final class Profile
{
    public static function get(): ?array
    {
        return Database::instance()->fetch('SELECT * FROM profile ORDER BY id ASC LIMIT 1');
    }

    public static function upsert(array $data): int
    {
        $existing = self::get();
        if ($existing) {
            Database::instance()->update('profile', $data, ['id' => (int)$existing['id']]);
            return (int)$existing['id'];
        }
        return Database::instance()->insert('profile', $data);
    }
}
