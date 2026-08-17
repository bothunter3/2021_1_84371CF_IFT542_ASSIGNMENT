<?php
session_id($argv[1]); // session ID fixed in advance by the attacker, as if from a shared cookie
require_once __DIR__ . '/../src/auth/login_secure.php';
$result = attempt_login("student1@local.edu", "StudentPass123!");
echo $result['message'] . "|" . $result['session_id'];
