<?php
// profile_secure.php
// SECURE VERSION, fixes the XSS flaw from profile_vulnerable.php

require_once __DIR__ . '/../utils/security.php';

// In a real request (not our CLI test), this sends the CSP and other
// security headers before any HTML is echoed.
if (!headers_sent()) {
    set_security_headers();
}

$fullName = $_POST['full_name'] ?? 'Guest';

echo "<div class='user_profile'>";
// SECURE: contextual output encoding, the value is escaped for the
// HTML context it appears in, so any HTML/JS syntax inside it is
// displayed as harmless literal text instead of being executed.
echo "<h3>Welcome, " . escape_html($fullName) . "</h3>";
echo "</div>";
