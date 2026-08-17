<?php
require_once __DIR__ . '/src/config/db.php';
$pdo = get_db_connection();
$rows = $pdo->query("SELECT id, event_type, details, logged_at FROM audit_logs ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    echo "[{$r['id']}] {$r['logged_at']} - {$r['event_type']}: {$r['details']}\n";
}
