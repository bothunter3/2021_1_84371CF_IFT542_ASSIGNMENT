<?php
// update_secure.php
// SECURE VERSION, fixes CSRF and mass assignment from update_vulnerable.php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../utils/security.php';

// Returns a result array instead of just acting, so it can be tested cleanly.
function update_profile_secure(int $userId, array $postData, ?string $csrfToken): array {
    // SECURE: CSRF token must match the one issued to this session.
    // A malicious site cannot forge a valid token, since it never had
    // access to the victim's session to read it.
    if (!verify_csrf_token($csrfToken)) {
        write_security_log("LOG_DENIED_CSRF", "CSRF token validation failed for user ID: " . $userId);
        return ['success' => false, 'message' => 'Invalid or missing CSRF token. Request denied.'];
    }

    // SECURE: only the full_name field is allowed to be updated here.
    // Anything else the client sends, such as role, is simply ignored.
    // This is the fix for mass assignment, an explicit allowlist of
    // fields the server is willing to accept, never whatever was sent.
    $fullName = trim($postData['full_name'] ?? '');
    if ($fullName === '' || strlen($fullName) < 2) {
        return ['success' => false, 'message' => 'Invalid name provided.'];
    }

    $pdo = get_db_connection();
    $stmt = $pdo->prepare("UPDATE users SET full_name = :name WHERE id = :id");
    $stmt->execute(['name' => $fullName, 'id' => $userId]);

    return ['success' => true, 'message' => 'Profile updated successfully.'];
}
