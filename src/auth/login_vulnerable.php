<?php
// login_vulnerable.php
// UNSAFE VERSION, for demonstration and explanation only.
// This file shows the exact pattern the handout warns against.

require_once __DIR__ . '/../config/db.php';
$pdo = get_db_connection();

// UNSAFE: raw user input taken directly from the request
$username = $_POST['username'];
$password = $_POST['password'];

// UNSAFE: user input is concatenated directly into the SQL string.
// The database cannot tell the difference between the intended query
// structure and text supplied by the attacker.
$sql = "SELECT * FROM users WHERE username = '" . $username . "' AND password_hash = '" . md5($password) . "'";
$result = $pdo->query($sql);
$user = $result->fetch();

if ($user) {
    echo "LOGIN SUCCESS for: " . $user['username'] . "\n";
} else {
    echo "LOGIN FAILED\n";
}
