<?php
declare(strict_types=1);

namespace App;

final class Session
{
    public static function start(array $appCfg): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) return;
        session_set_cookie_params([
            'lifetime' => $appCfg['session_lifetime_minutes'] * 60,
            'path'     => '/',
            'secure'   => false, // sandbox dev; flip to true behind HTTPS
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_name('PORTFOLIO_SESS');
        session_start();
    }

    public static function set(string $key, mixed $value): void { $_SESSION[$key] = $value; }
    public static function get(string $key, mixed $default = null): mixed { return $_SESSION[$key] ?? $default; }
    public static function has(string $key): bool { return array_key_exists($key, $_SESSION); }
    public static function forget(string $key): void { unset($_SESSION[$key]); }
    public static function regenerate(): void { session_regenerate_id(true); }
    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'] ?? '', (bool)($p['secure'] ?? false), (bool)($p['httponly'] ?? false));
        }
        session_destroy();
    }

    public static function flash(string $key, ?string $value = null): ?string
    {
        if ($value !== null) {
            $_SESSION['_flash'][$key] = $value;
            return null;
        }
        $msg = $_SESSION['_flash'][$key] ?? null;
        if ($msg !== null) unset($_SESSION['_flash'][$key]);
        return $msg;
    }
}
