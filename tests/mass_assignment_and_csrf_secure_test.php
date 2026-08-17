<?php
// Start the session FIRST, before any echo, same lesson learned in Task 2.
session_start();

require_once __DIR__ . '/../src/profile/update_secure.php';
require_once __DIR__ . '/../src/config/db.php';

$pdo = get_db_connection();

$before1 = $pdo->query("SELECT id, username, role, full_name FROM users WHERE id = 1")->fetch();

$maliciousPost = ['full_name' => 'John Doe', 'role' => 'admin'];
$result1 = update_profile_secure(1, $maliciousPost, "fake-or-missing-token");
$after1 = $pdo->query("SELECT id, username, role, full_name FROM users WHERE id = 1")->fetch();

$validToken = get_csrf_token();
$maliciousPost2 = ['full_name' => 'John Updated', 'role' => 'admin'];
$result2 = update_profile_secure(1, $maliciousPost2, $validToken);
$after2 = $pdo->query("SELECT id, username, role, full_name FROM users WHERE id = 1")->fetch();

// All processing done, now safe to print.
echo "=== TEST 1: Attack WITHOUT a valid CSRF token ===\n";
echo "BEFORE:\n"; print_r($before1);
echo "Result: " . $result1['message'] . "\n";
echo "AFTER:\n"; print_r($after1);

echo "\n=== TEST 2: Valid CSRF token, but role=admin still attempted (mass assignment test) ===\n";
echo "Result: " . $result2['message'] . "\n";
echo "AFTER:\n"; print_r($after2);
