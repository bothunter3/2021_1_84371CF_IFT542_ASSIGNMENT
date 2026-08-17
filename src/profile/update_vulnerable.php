<?php
// update_vulnerable.php
// UNSAFE VERSION, for demonstration only.
// No CSRF token check, and updates whatever fields are sent (mass assignment).

require_once __DIR__ . '/../config/db.php';

function update_profile_vulnerable(int $userId, array $postData): void {
    $pdo = get_db_connection();

    // VULNERABLE: no CSRF token verification at all, so any site that
    // can trick the victim's browser into submitting this form succeeds.

    // VULNERABLE: every field the client sends is written directly,
    // including fields the form was never meant to expose (e.g. role).
    foreach ($postData as $key => $value) {
        $pdo->query("UPDATE users SET $key = '$value' WHERE id = $userId");
    }
}
