<?php
declare(strict_types=1);

namespace App\Models;

use App\Database;

final class Admin
{
    public static function findById(int $id): ?array
    {
        return Database::instance()->fetch('SELECT * FROM admins WHERE id = :id', ['id' => $id]);
    }

    public static function findByUsernameOrEmail(string $needle): ?array
    {
        // Use distinct placeholders — PDO's non-emulated prepares disallow reusing one named param.
        return Database::instance()->fetch(
            'SELECT * FROM admins WHERE username = :name OR email = :email LIMIT 1',
            ['name' => $needle, 'email' => $needle]
        );
    }

    public static function create(string $username, string $email, string $password, ?string $displayName = null): int
    {
        return Database::instance()->insert('admins', [
            'username'      => $username,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'display_name'  => $displayName,
        ]);
    }

    public static function updatePassword(int $id, string $newPassword): void
    {
        Database::instance()->update('admins',
            ['password_hash' => password_hash($newPassword, PASSWORD_DEFAULT)],
            ['id' => $id]
        );
    }
}
