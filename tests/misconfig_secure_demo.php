<?php
require_once __DIR__ . '/../src/config/env_secure.php';
require_once __DIR__ . '/../src/config/db.php';

function safe_query(PDO $pdo, string $sql): array {
    try {
        $pdo->query($sql);
        return ['success' => true, 'message' => 'Query succeeded.'];
    } catch (PDOException $e) {
        // SECURE: log the real detail internally...
        error_log("[DB ERROR] " . $e->getMessage());
        // ...but show the user only a generic message.
        return ['success' => false, 'message' => 'A system error occurred. Please try again later.'];
    }
}

$pdo = get_db_connection();
$result = safe_query($pdo, "SELECT * FROM nonexistent_table_xyz");
echo "Message shown to user: " . $result['message'] . "\n\n";

echo "=== What actually got logged internally (logs/php_errors.log) ===\n";
echo file_get_contents(__DIR__ . '/../logs/php_errors.log');

echo "\n=== Testing the function that loads the secret WITHOUT the env var set ===\n";
try {
    get_required_secret('DB_ENCRYPTION_KEY');
} catch (RuntimeException $e) {
    echo "Caught expected error: " . $e->getMessage() . "\n";
}

echo "\n=== Testing WITH the env var properly set ===\n";
putenv('DB_ENCRYPTION_KEY=a-real-secret-loaded-from-environment');
echo "Loaded secret (first 10 chars only, for demo): " . substr(get_required_secret('DB_ENCRYPTION_KEY'), 0, 10) . "...\n";
