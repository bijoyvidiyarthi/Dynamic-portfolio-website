<?php
/**
 * Router script for PHP's built-in web server (`php -S 0.0.0.0:8000 -t backend/public router.php`).
 *  - Serves real files (assets, uploads) directly.
 *  - Routes everything else through index.php.
 */

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

// Serve uploaded files from outside public/ (../uploads/<path>)
if (preg_match('#^/uploads/(.+)$#', $path, $m)) {
    $file = realpath(__DIR__ . '/../uploads/' . $m[1]);
    $base = realpath(__DIR__ . '/../uploads');
    if ($file && $base && str_starts_with($file, $base) && is_file($file)) {
        $mime = mime_content_type($file) ?: 'application/octet-stream';
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($file));
        header('Cache-Control: public, max-age=86400');
        readfile($file);
        return true;
    }
    http_response_code(404);
    return true;
}

// Serve real assets that live under public/
$publicFile = __DIR__ . $path;
if ($path !== '/' && is_file($publicFile)) {
    return false; // let the built-in server handle it
}

require __DIR__ . '/index.php';
