<?php
require_once __DIR__ . '/src/config/db.php';
$pdo = get_db_connection();

// SECURE: Argon2id - a slow, salted, adaptive hashing algorithm.
// Unlike MD5 (fast, unsalted, broken), Argon2id is deliberately slow
// and includes a random salt automatically, making brute-force and
// rainbow-table attacks impractical.
$secureHash = password_hash("StudentPass123!", PASSWORD_ARGON2ID);

$stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE username = ?");
$stmt->execute([$secureHash, "student1@local.edu"]);

echo "Password re-hashed with Argon2id.\n";
echo "New hash: $secureHash\n";
