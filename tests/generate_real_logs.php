<?php
session_start();
require_once __DIR__ . '/../src/auth/login_secure.php';
require_once __DIR__ . '/../src/profile/update_secure.php';

// A realistic mixed sequence of events
attempt_login("not-a-valid-email", "whatever");                       // validation was rejected
attempt_login("student1@local.edu", "wrongpass1");                     // failed login
attempt_login("student1@local.edu", "StudentPass123!");                // successful login
update_profile_secure(1, ['full_name' => 'John Doe', 'role' => 'admin'], "bad-token"); // CSRF was denied

echo "All events generated.\n";
