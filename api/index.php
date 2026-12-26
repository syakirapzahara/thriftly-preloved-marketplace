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

// Zero-DB-Hosting Demo Mode: copy pre-seeded SQLite DB into writable /tmp on cold start
$dbConnection = $_ENV['DB_CONNECTION'] ?? getenv('DB_CONNECTION') ?: 'sqlite';
if ($dbConnection === 'sqlite') {
    $targetDb = $_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: '/tmp/database.sqlite';
    $seedDb = __DIR__ . '/../database/vercel-demo.sqlite';

    if (! file_exists($targetDb) && file_exists($seedDb)) {
        @copy($seedDb, $targetDb);
    }
}

require __DIR__ . '/../public/index.php';
