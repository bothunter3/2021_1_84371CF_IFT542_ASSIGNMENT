<?php
require_once __DIR__ . '/src/config/db.php';
$pdo = get_db_connection();
$rows = $pdo->query("SELECT id, username, password_hash, full_name, role, created_at FROM users")->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($rows, JSON_PRETTY_PRINT);
