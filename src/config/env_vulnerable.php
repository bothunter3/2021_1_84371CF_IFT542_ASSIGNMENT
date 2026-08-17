<?php
// env_vulnerable.php
// UNSAFE VERSION, for demonstration only.

// VULNERABLE: debug mode left on, showing full error details to users
ini_set('display_errors', '1');
error_reporting(E_ALL);

// VULNERABLE: a default admin account with a commonly known password,
// left in place from initial setup.
const DEFAULT_ADMIN_USERNAME = "admin@local.edu";
const DEFAULT_ADMIN_PASSWORD = "admin123"; // never changed after install

// VULNERABLE: secret hardcoded directly in source code.
const DB_ENCRYPTION_KEY = "my super secret key 12345";
