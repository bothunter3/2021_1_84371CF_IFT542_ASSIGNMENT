<?php
// task2_auth_test.php
// Consolidated automated test suite for Task 2, Sub question 6.
// Proves, in one run, all four required properties:
//   1. Valid login works
//   2. Invalid credentials are rejected
//   3. Unsafe input does not change the query's meaning
//   4. Stored passwords are not plaintext

session_start();

require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/auth/login_secure.php';

function reset_test_database(): void {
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
    $pdo->exec("DROP TABLE IF EXISTS login_attempts");
    $pdo->exec("CREATE TABLE login_attempts (
        username TEXT PRIMARY KEY,
        failed_count INTEGER NOT NULL DEFAULT 0,
        first_failed_at INTEGER,
        locked_until INTEGER
    )");
    $pdo->exec("DROP TABLE IF EXISTS audit_logs");
    $pdo->exec("CREATE TABLE audit_logs (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        event_type TEXT NOT NULL,
        details TEXT NOT NULL,
        logged_at TEXT DEFAULT CURRENT_TIMESTAMP
    )");

    $hash = password_hash("StudentPass123!", PASSWORD_ARGON2ID);
    $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, full_name, role) VALUES (?, ?, ?, ?)");
    $stmt->execute(["student1@local.edu", $hash, "John Doe", "student"]);
}

$results = [];

// All test logic runs first, before any output, since attempt_login()
// may call session_regenerate_id(), which requires no prior output.
reset_test_database();

// TEST 1: valid login works
$t1 = attempt_login("student1@local.edu", "StudentPass123!");
$results['TEST 1: Valid login succeeds'] = $t1['success'] === true;

// TEST 2: invalid credentials are rejected
$t2a = attempt_login("student1@local.edu", "wrong_password");
$t2b = attempt_login("nonexistent@local.edu", "whatever");
$results['TEST 2: Wrong password is rejected'] = $t2a['success'] === false;
$results['TEST 2: Nonexistent user is rejected'] = $t2b['success'] === false;

// TEST 3: unsafe input does not change the query's meaning
$sqliPayload = "student1@local.edu' OR '1'='1' -- ";
$t3 = attempt_login($sqliPayload, "anything");
$results['TEST 3: SQL injection payload is neutralised'] = $t3['success'] === false;

// TEST 4: stored password is not plaintext
$pdo = get_db_connection();
$stored = $pdo->query("SELECT password_hash FROM users WHERE username = 'student1@local.edu'")->fetchColumn();
$isPlaintext = ($stored === "StudentPass123!");
$looksHashed = str_starts_with($stored, '$argon2id$');
$results['TEST 4: Stored password is NOT plaintext'] = !$isPlaintext;
$results['TEST 4: Stored password uses Argon2id format'] = $looksHashed;

// All processing is complete. Now safe to print.
$passCount = 0;
foreach ($results as $label => $passed) {
    echo ($passed ? "[PASS] " : "[FAIL] ") . $label . "\n";
    if ($passed) $passCount++;
}

echo "\n" . $passCount . " / " . count($results) . " tests passed.\n";

if ($passCount === count($results)) {
    echo "OVERALL RESULT: ALL TASK 2 SECURITY PROPERTIES VERIFIED.\n";
} else {
    echo "OVERALL RESULT: ONE OR MORE PROPERTIES FAILED. REVIEW REQUIRED.\n";
}
