<?php
declare(strict_types=1);

namespace App;

final class Csrf
{
    public static function token(): string
    {
        $tok = Session::get('_csrf');
        if (!is_string($tok) || $tok === '') {
            $tok = bin2hex(random_bytes(32));
            Session::set('_csrf', $tok);
        }
        return $tok;
    }

    public static function check(?string $supplied): bool
    {
        $expected = Session::get('_csrf');
        return is_string($expected) && is_string($supplied) && hash_equals($expected, $supplied);
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8') . '">';
    }
}
