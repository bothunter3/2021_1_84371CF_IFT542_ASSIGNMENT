<?php
require_once __DIR__ . '/../src/auth/login_secure.php';

// IMPORTANT (lesson from debugging): all login results must be computed
// FIRST, before any echo happens. session_regenerate_id() inside
// attempt_login() sends a cookie header, and PHP cannot send headers
// after output has already started. So we collect results first,
// then print them all together afterward.

$cases = [
    ["Malformed username format", "notanemail", "whatever"],
    ["Valid format, nonexistent user", "ghost@local.edu", "whatever"],
    ["Existing user, wrong password", "student1@local.edu", "wrongpass"],
    ["Existing user, correct password", "student1@local.edu", "StudentPass123!"],
    ["SQL injection payload as username", "student1@local.edu' OR '1'='1' -- ", "whatever"],
];

$results = [];
foreach ($cases as [$label, $username, $password]) {
    $results[] = [$label, $username, $password, attempt_login($username, $password)];
}

foreach ($results as [$label, $username, $password, $result]) {
    echo "[$label]\n";
    echo "  Input username: " . var_export($username, true) . "\n";
    echo "  Input password: " . var_export($password, true) . "\n";
    echo "  Result: " . ($result['success'] ? "SUCCESS" : "FAILED") . ", message shown to user: \"" . $result['message'] . "\"\n\n";
}
