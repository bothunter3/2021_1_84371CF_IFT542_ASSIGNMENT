<?php
// preview_secure.php
// SECURE VERSION, fixes the SSRF flaw from preview_vulnerable.php

// SECURE: only these exact, trusted hosts may be fetched from.
// This is the "destination allowlist" the handout calls for.
const ALLOWED_HOSTS = [
    'library.example.edu',
    'documents.example.edu',
];

function is_blocked_address(string $ip): bool {
    // Rejects loopback (127.0.0.1, ::1), private network ranges
    // (10.x, 172.16 through 172.31, 192.168.x), and the commonly known cloud
    // metadata address (169.254.169.254) used in real SSRF attacks
    // to steal cloud credentials.
    if ($ip === '127.0.0.1' || $ip === '::1') return true;
    if ($ip === '169.254.169.254') return true;
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
        return true; // private or reserved range
    }
    return false;
}

function fetch_preview_secure(string $url): array {
    $parts = parse_url($url);
    if (!$parts || empty($parts['host']) || empty($parts['scheme'])) {
        return ['success' => false, 'message' => 'Invalid URL format.'];
    }

    // SECURE: only allow http/https, never file://, gopher://, etc.
    if (!in_array($parts['scheme'], ['http', 'https'], true)) {
        return ['success' => false, 'message' => 'Unsupported URL scheme.'];
    }

    // SECURE: destination allowlist, only known and trusted hosts are allowed.
    if (!in_array($parts['host'], ALLOWED_HOSTS, true)) {
        return ['success' => false, 'message' => 'Destination host is not on the allowed list.'];
    }

    // SECURE: resolve the host and block internal/metadata/private addresses,
    // even if the hostname itself looked fine (defence in depth against
    // DNS tricks that resolve an a name that looks allowed to an internal IP).
    $resolvedIp = gethostbyname($parts['host']);
    if (is_blocked_address($resolvedIp)) {
        return ['success' => false, 'message' => 'Destination address is not permitted.'];
    }

    $context = stream_context_create(['http' => ['timeout' => 2]]);
    $result = @file_get_contents($url, false, $context);
    return $result === false
        ? ['success' => false, 'message' => 'Fetch failed.']
        : ['success' => true, 'message' => $result];
}
