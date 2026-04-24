<?php
/**
 * Application configuration.
 * Reads from environment variables with safe defaults for the Replit dev workspace.
 */
declare(strict_types=1);

return [
    'app' => [
        'name'        => getenv('APP_NAME') ?: 'Anik Sen Portfolio',
        'env'         => getenv('APP_ENV') ?: 'development',
        'debug'       => filter_var(getenv('APP_DEBUG') ?: 'true', FILTER_VALIDATE_BOOL),
        'base_url'    => rtrim((string)(getenv('APP_BASE_URL') ?: ''), '/'),
        'admin_path'  => '/admin',
        'api_path'    => '/api',
        'timezone'    => getenv('APP_TIMEZONE') ?: 'Asia/Dhaka',
        'session_lifetime_minutes' => 120,
    ],
    'db' => [
        'driver'   => 'mysql',
        'host'     => getenv('DB_HOST') ?: '127.0.0.1',
        'port'     => (int)(getenv('DB_PORT') ?: 3000),
        'database' => getenv('DB_NAME') ?: 'portfolio',
        'username' => getenv('DB_USER') ?: 'root',
        'password' => getenv('DB_PASS') ?: '',
        'charset'  => 'utf8mb4',
    ],
    'paths' => [
        'root'    => dirname(__DIR__),
        'uploads' => dirname(__DIR__) . '/uploads',
    ],
    'uploads' => [
        // Public URL prefix that the API will prepend to image filenames it returns.
        'public_url' => '/uploads',
        'max_bytes'  => 8 * 1024 * 1024,
        'allowed_mime' => [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
        ],
    ],
    'cors' => [
        // Allow the React dev server (and same-origin admin) to call the API.
        'allowed_origins' => ['*'],
        'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
        'allowed_headers' => ['Content-Type', 'X-CSRF-Token', 'Authorization'],
    ],
];
