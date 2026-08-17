<?php
require_once __DIR__ . '/src/config/db.php';
$pdo = get_db_connection();

$pdo->exec("DROP TABLE IF EXISTS login_attempts");
$pdo->exec("CREATE TABLE login_attempts (
    username TEXT PRIMARY KEY,
    failed_count INTEGER NOT NULL DEFAULT 0,
    first_failed_at INTEGER,
    locked_until INTEGER
)");
echo "login_attempts table created.\n";
