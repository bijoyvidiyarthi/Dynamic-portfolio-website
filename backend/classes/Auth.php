<?php
declare(strict_types=1);

namespace App;

use App\Models\Admin;

final class Auth
{
    public static function attempt(string $username, string $password): bool
    {
        $user = Admin::findByUsernameOrEmail($username);
        if ($user === null) return false;
        if (!password_verify($password, $user['password_hash'])) return false;

        Session::regenerate();
        Session::set('admin_id', (int)$user['id']);
        Session::set('admin_username', $user['username']);
        Session::set('admin_display_name', $user['display_name'] ?: $user['username']);
        return true;
    }

    public static function logout(): void
    {
        Session::forget('admin_id');
        Session::forget('admin_username');
        Session::forget('admin_display_name');
        Session::regenerate();
    }

    public static function check(): bool
    {
        return is_int(Session::get('admin_id'));
    }

    public static function user(): ?array
    {
        $id = Session::get('admin_id');
        if (!is_int($id)) return null;
        return Admin::findById($id);
    }
}
