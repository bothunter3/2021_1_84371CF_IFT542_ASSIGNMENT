<?php
// preview_vulnerable.php
// UNSAFE VERSION, for demonstration only.
// The server fetches WHATEVER URL the client supplies, with no checks.

function fetch_preview_vulnerable(string $url): string {
    // VULNERABLE: no validation of the destination at all.
    // An attacker can point this at an address that is internal only
    // (e.g. http://127.0.0.1/, http://169.254.169.254/ cloud metadata,
    // or an internal admin panel) and the SERVER will make that
    // request on the attacker's behalf, potentially reaching systems
    // the attacker could never reach directly.
    $context = stream_context_create(['http' => ['timeout' => 2]]);
    $result = @file_get_contents($url, false, $context);
    return $result === false ? "FETCH FAILED" : $result;
}
