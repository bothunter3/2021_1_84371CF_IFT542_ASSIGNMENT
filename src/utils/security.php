<?php
// security.php
// Shared security helper functions used across Task 3.

// Escapes output for safe placement inside HTML content.
// htmlspecialchars() converts characters like < > " ' & into their
// HTML entity equivalents, so the browser displays them as literal
// text instead of interpreting them as HTML/JavaScript.
function escape_html(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Sets a restrictive Content-Security-Policy header, as defence in depth.
// This restricts which sources scripts/styles may load from, so even if
// an encoding mistake slipped through somewhere, an injected <script>
// pointing to an external site would still be blocked by the browser.
function set_security_headers(): void {
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; object-src 'none'; frame-ancestors 'none';");
    header("X-Content-Type-Options: nosniff");
    header("X-Frame-Options: DENY");
    header("Referrer-Policy: strict-origin-when-cross-origin");
}

// CSRF token helpers

// Generates a token tied to the current session and stores it there.
// A form must send this token back; a forged request from another
// site cannot know it, since it never had access to the victim's session.
function get_csrf_token(): string {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verifies a submitted token against the one stored in the session.
// hash_equals() is used instead of === to avoid comparison based on timing
// attacks that could leak the token character by character.
function verify_csrf_token(?string $submittedToken): bool {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token']) || empty($submittedToken)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $submittedToken);
}

// Security event logging

// Records a event relevant to security with who/what/when, exactly as the
// handout requires: "log event relevant to securitys... with enough context
// (who, what, when) WITHOUT recording sensitive data such as passwords,
// full card numbers, or tokens."
//
// $details must NEVER contain a password, a full session token, or a
// full CSRF token, only identifying context such as a username, and
// what happened.
function write_security_log(string $eventType, string $details): void {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("INSERT INTO audit_logs (event_type, details) VALUES (?, ?)");
    $stmt->execute([$eventType, $details]);
}
