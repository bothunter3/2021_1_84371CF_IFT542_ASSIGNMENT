<?php
// login_secure.php
// SECURE VERSION, builds up across Task 2:
//   Sub Q2: parameterised query (prevents SQL injection)
//   Sub Q3: input validation + generic error messages
//   Sub Q4: Argon2id password hashing
//   Sub Q5: rate limiting, lockout, and session ID regeneration, added here

// IMPORTANT: session_start() must run before ANY other output on a real
// page (PHP sends session cookies via HTTP headers, and headers must be
// sent before the page body). It is placed here, at the very top of the
// file, for that reason, and not inside the function, where it would run
// too late on a real page that has already printed something.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../utils/security.php';

const GENERIC_LOGIN_ERROR = "Invalid username or password.";
const LOCKOUT_ERROR       = "Too many failed attempts. Please try again in 15 minutes.";
const MAX_ATTEMPTS        = 5;
const LOCKOUT_SECONDS     = 900; // 15 minutes, as named in the handout's lab exercises

function is_locked_out(PDO $pdo, string $username): bool {
    $stmt = $pdo->prepare("SELECT locked_until FROM login_attempts WHERE username = ?");
    $stmt->execute([$username]);
    $row = $stmt->fetch();
    return $row && $row['locked_until'] !== null && time() < $row['locked_until'];
}

function record_failed_attempt(PDO $pdo, string $username): void {
    $stmt = $pdo->prepare("SELECT * FROM login_attempts WHERE username = ?");
    $stmt->execute([$username]);
    $row = $stmt->fetch();

    if (!$row) {
        $pdo->prepare("INSERT INTO login_attempts (username, failed_count, first_failed_at) VALUES (?, 1, ?)")
            ->execute([$username, time()]);
        return;
    }

    $newCount = $row['failed_count'] + 1;
    $lockedUntil = $newCount >= MAX_ATTEMPTS ? time() + LOCKOUT_SECONDS : null;

    $pdo->prepare("UPDATE login_attempts SET failed_count = ?, locked_until = ? WHERE username = ?")
        ->execute([$newCount, $lockedUntil, $username]);
}

function reset_attempts(PDO $pdo, string $username): void {
    $pdo->prepare("DELETE FROM login_attempts WHERE username = ?")->execute([$username]);
}

function attempt_login(string $rawUsername, string $rawPassword): array {
    $username = trim($rawUsername);
    if ($username === '' || !filter_var($username, FILTER_VALIDATE_EMAIL)) {
        write_security_log("LOG_REJECTED_VALIDATION", "Invalid email format on login attempt.");
        return ['success' => false, 'message' => GENERIC_LOGIN_ERROR];
    }
    if ($rawPassword === '' || strlen($rawPassword) > 200) {
        write_security_log("LOG_REJECTED_VALIDATION", "Invalid password format on login attempt for username: " . $username);
        return ['success' => false, 'message' => GENERIC_LOGIN_ERROR];
    }

    $pdo = get_db_connection();

    // Rate limiting and lockout check, Sub Q5
    if (is_locked_out($pdo, $username)) {
        write_security_log("LOG_DENIED_AUTHZ", "Login denied - account locked out: " . $username);
        return ['success' => false, 'message' => LOCKOUT_ERROR];
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($rawPassword, $user['password_hash'])) {
        record_failed_attempt($pdo, $username);
        // SECURE LOGGING: record the failed attempt (who + what + when).
        // Note: we log the username, NEVER the password that was tried.
        write_security_log("LOG_FAILED_LOGIN", "Failed login attempt for username: " . $username);
        return ['success' => false, 'message' => GENERIC_LOGIN_ERROR];
    }

    // Successful login, reset attempt counter
    reset_attempts($pdo, $username);
    write_security_log("LOG_SUCCESSFUL_LOGIN", "User logged in: " . $user['username']);

    // Session ID regeneration, Sub Q5
    // The session was already started at the top of this file (before
    // any output). Here we only need to swap in a fresh ID now that the
    // user is authenticated, which invalidates any session ID from before login
    // an attacker might have set (session fixation defence).
    session_regenerate_id(true);
    $_SESSION['user_id']  = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role']     = $user['role'];

    return [
        'success' => true,
        'message' => "Login successful.",
        'user' => $user['username'],
        'session_id' => session_id(),
    ];
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $result = attempt_login($_POST['username'] ?? '', $_POST['password'] ?? '');
    echo $result['message'] . "\n";
}
