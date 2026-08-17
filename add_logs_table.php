<?php
require_once __DIR__ . '/src/config/db.php';
$pdo = get_db_connection();

$pdo->exec("DROP TABLE IF EXISTS audit_logs");
$pdo->exec("CREATE TABLE audit_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    event_type TEXT NOT NULL,
    details TEXT NOT NULL,
    logged_at TEXT DEFAULT CURRENT_TIMESTAMP
)");
echo "audit_logs table created.\n";
