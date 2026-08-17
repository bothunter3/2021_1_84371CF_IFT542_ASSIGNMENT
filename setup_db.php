<?php
require_once __DIR__ . '/src/config/db.php';

$pdo = get_db_connection();

$pdo->exec("DROP TABLE IF EXISTS users");
$pdo->exec("CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    full_name TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'student',
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
)");

// Seed with a test student using an INSECURE fast hash on purpose,
// so Task 2 sub-question 1 can demonstrate the vulnerable login pattern.
// We will replace this with a secure hash later in sub-question 4.
$insecureHash = md5("StudentPass123!"); // INSECURE - for demonstration only
$stmt = $pdo->prepare("INSERT INTO users (username, password_hash, full_name, role) VALUES (?, ?, ?, ?)");
$stmt->execute(["student1@local.edu", $insecureHash, "John Doe", "student"]);

echo "Database created and seeded.\n";

$check = $pdo->query("SELECT id, username, password_hash, full_name, role FROM users")->fetchAll();
print_r($check);
