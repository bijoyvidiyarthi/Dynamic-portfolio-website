<?php
declare(strict_types=1);

namespace App;

/**
 * Tiny PSR-4 style autoloader.
 * App\Foo\Bar -> backend/classes/Foo/Bar.php
 * App\Controllers\Admin\Foo -> backend/controllers/Admin/Foo.php
 * App\Models\Foo -> backend/models/Foo.php
 */
final class Autoloader
{
    private static array $namespaces = [
        'App\\Controllers\\' => '/controllers/',
        'App\\Models\\'      => '/models/',
        'App\\'              => '/classes/',
    ];

    public static function register(string $backendRoot): void
    {
        spl_autoload_register(function (string $class) use ($backendRoot): void {
            foreach (self::$namespaces as $prefix => $dir) {
                if (str_starts_with($class, $prefix)) {
                    $relative = substr($class, strlen($prefix));
                    $path = $backendRoot . $dir . str_replace('\\', '/', $relative) . '.php';
                    if (is_file($path)) {
                        require_once $path;
                        return;
                    }
                }
            }
        });
    }
}
