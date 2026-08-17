<?php
// env_secure.php
// SECURE VERSION, fixes debug mode, default credentials, and hardcoded secrets.

// SECURE: debug output disabled. Detailed errors are logged internally
// only (Module 9's "log detailed errors internally only" rule),
// never shown to the user.
ini_set('display_errors', '0');
error_reporting(E_ALL); // still track errors, just don't display them
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/../../logs/php_errors.log');

// SECURE: no default admin account exists in code at all. Any admin
// account must be created explicitly with a unique password during
// setup, so there is nothing here for an attacker to guess.

// SECURE: secrets are read from environment variables, never
// hardcoded in source. If the variable isn't set, we fail loudly
// rather than silently falling back to an insecure default.
function get_required_secret(string $name): string {
    $value = getenv($name);
    if ($value === false || $value === '') {
        throw new RuntimeException("Required secret '$name' is not set in the environment.");
    }
    return $value;
}
