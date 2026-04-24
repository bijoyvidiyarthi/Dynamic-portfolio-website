<?php
/**
 * Bootstraps the portfolio database:
 *   1. Applies schema.sql (drops & recreates tables).
 *   2. Applies seed.sql (Anik Sen demo data).
 *   3. Creates the default admin user (admin / ChangeMe123!) if none exists.
 *
 * Usage:  php backend/scripts/seed.php
 */
declare(strict_types=1);

$BACKEND_ROOT = dirname(__DIR__);
require_once $BACKEND_ROOT . '/classes/Autoloader.php';
\App\Autoloader::register($BACKEND_ROOT);

$config = require $BACKEND_ROOT . '/config/config.php';

\App\Database::init($config['db']);
$pdo = \App\Database::instance()->pdo();

function execMulti(\PDO $pdo, string $file): void {
    $sql = file_get_contents($file);
    if ($sql === false) throw new RuntimeException("Cannot read $file");
    // Strip line comments (starting with --) but keep inside strings.
    $clean = preg_replace('/^\s*--.*$/m', '', $sql) ?? $sql;
    // Naive split on `;` at end of line — fine for our hand-authored scripts.
    foreach (preg_split('/;\s*\n/', $clean) as $stmt) {
        $stmt = trim($stmt);
        if ($stmt === '') continue;
        $pdo->exec($stmt);
    }
}

echo "→ Applying schema...\n";
execMulti($pdo, $BACKEND_ROOT . '/config/schema.sql');

echo "→ Applying seed data...\n";
execMulti($pdo, $BACKEND_ROOT . '/config/seed.sql');

echo "→ Ensuring default admin user...\n";
$existing = $pdo->query('SELECT id FROM admins LIMIT 1')->fetch(\PDO::FETCH_ASSOC);
if (!$existing) {
    $hash = password_hash('ChangeMe123!', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare(
        'INSERT INTO admins (username, email, password_hash, display_name) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute(['admin', 'admin@example.com', $hash, 'Anik Sen']);
    echo "  Created admin: admin / ChangeMe123!\n";
} else {
    echo "  Admin user already exists, skipping.\n";
}

echo "✓ Seed complete.\n";
