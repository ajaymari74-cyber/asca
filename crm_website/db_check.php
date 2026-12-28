<?php
// db_check.php — Quick Hostinger DB Verification Tool (Delete after confirming!)
header('Content-Type: text/plain; charset=UTF-8');
require_once __DIR__ . '/includes/config.php';

echo "ASCA Hostinger DB Check\n";
echo "=======================\n";
echo "Status       : CONNECTED OK\n";
echo "Matched Host : " . DB_HOST . "\n";
echo "Database     : " . DB_NAME . "\n";
echo "PHP Version  : " . PHP_VERSION . "\n\n";

$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
echo "Tables (" . count($tables) . "):\n";
foreach ($tables as $t) {
    $cnt = $pdo->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();
    echo sprintf("  - %-25s %d rows\n", $t, $cnt);
}
echo "\nTIP: Delete db_check.php once everything is verified.\n";
