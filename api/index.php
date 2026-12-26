<?php

// Ensure writable /tmp directories exist in Vercel's read-only serverless filesystem
$tmpDirs = [
    '/tmp/storage/app/public',
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/bootstrap/cache',
];

foreach ($tmpDirs as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Set serverless defaults directly in PHP runtime (only if not overridden in Vercel Dashboard)
$setDefaultEnv = static function (string $key, string $value): void {
    $existing = $_SERVER[$key] ?? $_ENV[$key] ?? getenv($key);
    if ($existing === false || $existing === null || $existing === '') {
        putenv("{$key}={$value}");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
};

$setDefaultEnv('VERCEL', '1');
$setDefaultEnv('APP_NAME', 'Thriftly');
$setDefaultEnv('APP_ENV', 'production');
$setDefaultEnv('APP_DEBUG', 'false');
$setDefaultEnv('APP_LOCALE', 'id');
$setDefaultEnv('APP_FALLBACK_LOCALE', 'en');
$setDefaultEnv('APP_CONFIG_CACHE', '/tmp/bootstrap/cache/config.php');
$setDefaultEnv('APP_EVENTS_CACHE', '/tmp/bootstrap/cache/events.php');
$setDefaultEnv('APP_PACKAGES_CACHE', '/tmp/bootstrap/cache/packages.php');
$setDefaultEnv('APP_ROUTES_CACHE', '/tmp/bootstrap/cache/routes.php');
$setDefaultEnv('APP_SERVICES_CACHE', '/tmp/bootstrap/cache/services.php');
$setDefaultEnv('VIEW_COMPILED_PATH', '/tmp/storage/framework/views');
$setDefaultEnv('DB_CONNECTION', 'sqlite');
$setDefaultEnv('DB_DATABASE', '/tmp/database.sqlite');
$setDefaultEnv('CACHE_STORE', 'array');
$setDefaultEnv('SESSION_DRIVER', 'cookie');
$setDefaultEnv('QUEUE_CONNECTION', 'sync');
$setDefaultEnv('LOG_CHANNEL', 'stderr');

// Zero-DB-Hosting Demo Mode: copy pre-seeded SQLite DB into writable /tmp on cold start
$dbConnection = $_SERVER['DB_CONNECTION'] ?? $_ENV['DB_CONNECTION'] ?? getenv('DB_CONNECTION') ?: 'sqlite';
if ($dbConnection === 'sqlite') {
    $targetDb = $_SERVER['DB_DATABASE'] ?? $_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: '/tmp/database.sqlite';
    $seedDb = __DIR__ . '/../database/vercel-demo.sqlite';

    if (! file_exists($targetDb) && file_exists($seedDb)) {
        @copy($seedDb, $targetDb);
    }
}

require __DIR__ . '/../public/index.php';
