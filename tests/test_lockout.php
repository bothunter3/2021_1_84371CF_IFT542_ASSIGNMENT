<?php
require_once __DIR__ . '/../src/auth/login_secure.php';

echo "=== Simulating 5 failed login attempts, then a 6th ===\n\n";
for ($i = 1; $i <= 6; $i++) {
    $result = attempt_login("student1@local.edu", "wrong_password_$i");
    echo "Attempt $i: " . $result['message'] . "\n";
}

echo "\n=== Now trying the CORRECT password while locked out ===\n";
$result = attempt_login("student1@local.edu", "StudentPass123!");
echo "Result: " . $result['message'] . "\n";
