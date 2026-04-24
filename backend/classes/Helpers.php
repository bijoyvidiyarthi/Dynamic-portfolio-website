<?php
declare(strict_types=1);

namespace App;

final class Helpers
{
    public static function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = trim((string)$text, '-');
        $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        $text = preg_replace('~[^a-z0-9-]+~', '', $text);
        $text = preg_replace('~-+~', '-', (string)$text);
        return $text === '' ? 'item' : $text;
    }

    public static function uniqueSlug(string $text, string $table, string $column = 'slug', ?int $ignoreId = null): string
    {
        $base = self::slugify($text);
        $slug = $base;
        $i = 2;
        while (true) {
            $sql = "SELECT id FROM `$table` WHERE `$column` = :slug" . ($ignoreId !== null ? ' AND id <> :id' : '');
            $params = ['slug' => $slug];
            if ($ignoreId !== null) $params['id'] = $ignoreId;
            $row = Database::instance()->fetch($sql, $params);
            if ($row === null) return $slug;
            $slug = $base . '-' . $i++;
        }
    }
}
