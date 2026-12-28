<?php
// includes/config.php — Unified ASCA Hostinger Configuration (Auto-Fallback DB Host)

$is_local = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1'], true);
ini_set('display_errors', $is_local ? '1' : '0');
ini_set('display_startup_errors', $is_local ? '1' : '0');
error_reporting(E_ALL);

define('APP_NAME', 'ASCA — Association of Computer Application');

// Dynamic Base URL for root or subfolder deployments on Hostinger
$protocol = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ||
             (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https'))
             ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$proj_root_fs = str_replace('\\', '/', realpath(dirname(__DIR__)) ?: dirname(__DIR__));
$script_fs = str_replace('\\', '/', realpath($_SERVER['SCRIPT_FILENAME'] ?? '') ?: ($_SERVER['SCRIPT_FILENAME'] ?? ''));
$script_relative = str_ireplace($proj_root_fs, '', $script_fs);
$script_url = $_SERVER['SCRIPT_NAME'] ?? '';
$subdir_len = strlen($script_url) - strlen($script_relative);
$subdir_url = $subdir_len > 0 ? substr($script_url, 0, $subdir_len) : '';
$subdir_url = rtrim($subdir_url, '/');

define('BASE_URL', $protocol . '://' . $host . $subdir_url . '/');
define('ADMIN_URL', BASE_URL . 'admin/');
define('ROOT_PATH', dirname(__DIR__) . '/');

// Database Credentials (Hostinger MySQL)
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'u671259361_Astra2k26');
define('DB_USER', getenv('DB_USER') ?: 'u671259361_AstraDev');
define('DB_PASS', getenv('DB_PASS') ?: 'ascamobileappDB2k');
define('DB_CHARSET', 'utf8mb4');

// Auto-try localhost FIRST (required inside Hostinger public_html!),
// then 127.0.0.1, then external hostname srv1002.hstgr.io
$custom_host = getenv('DB_HOST');
$db_hosts_to_try = $custom_host
    ? [$custom_host, 'localhost', '127.0.0.1', 'srv1002.hstgr.io']
    : ['localhost', '127.0.0.1', 'srv1002.hstgr.io'];
$db_hosts_to_try = array_values(array_unique($db_hosts_to_try));

$pdo = null;
$last_db_error = '';
$connected_host = '';

foreach ($db_hosts_to_try as $try_host) {
    try {
        $dsn = "mysql:host={$try_host};port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 5,
        ]);
        $connected_host = $try_host;
        break;
    } catch (PDOException $e) {
        $last_db_error = "[$try_host] " . $e->getMessage();
    }
}

define('DB_HOST', $connected_host ?: 'localhost');

if (!$pdo) {
    error_log("Database Connection Failed (all hosts): " . $last_db_error);
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Database Setup Required</title>'
       . '<style>body{font-family:system-ui,sans-serif;background:#070b19;color:#f8fafc;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:24px}'
       . '.card{max-width:560px;background:#11182d;border:1px solid #1e2a4a;border-radius:20px;padding:28px;box-shadow:0 20px 50px rgba(0,0,0,.4)}'
       . 'code{background:#0b1120;padding:3px 7px;border-radius:6px;color:#38bdf8;font-size:13px}</style></head><body>'
       . '<div class="card"><h2 style="margin-top:0;color:#fb7185">Database Connection Unavailable</h2>'
       . '<p style="color:#cbd5e1">Unable to connect to MySQL database <code>' . htmlspecialchars(DB_NAME) . '</code> as user <code>' . htmlspecialchars(DB_USER) . '</code>.</p>'
       . '<p style="color:#94a3b8;font-size:13px"><strong>Quick Check:</strong> Verify the database password in <code>includes/config.php</code> matches Hostinger hPanel → Databases → MySQL Databases, and ensure the user is assigned to the database.</p>'
       . '<details style="margin-top:12px;color:#94a3b8;font-size:12px"><summary>Technical details</summary><p>' . htmlspecialchars($last_db_error) . '</p></details>'
       . '</div></body></html>';
    exit;
}

// Common Zoho Catalyst Backend URL (live AppSail deployment)
define('CATALYST_API_URL', getenv('CATALYST_API_URL') ?: 'https://ascaapi-50049461484.development.catalystappsail.in');
define('CACHE_WEBHOOK_SECRET', getenv('CACHE_WEBHOOK_SECRET') ?: '64d597801ea1dfb2526cdaed8df13610');
