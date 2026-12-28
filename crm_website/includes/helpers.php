<?php
// includes/helpers.php — Safe PDO helpers, uploads, metrics & Catalyst cache sync

function pdoExecute($pdo, $sql, $params = []) {
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log("DB Error: " . $e->getMessage() . " in SQL: " . $sql);
        return false;
    }
}

/**
 * Notify the Zoho Catalyst common backend to clear its micro-cache
 * so any CRM update immediately reflects in the Flutter mobile app.
 */
function invalidateCatalystCache(array $prefixes = []): void {
    if (!defined('CATALYST_API_URL') || empty(CATALYST_API_URL)) return;
    $url = rtrim(CATALYST_API_URL, '/') . '/api/cache/invalidate';
    $payload = json_encode(['prefixes' => $prefixes]);
    $headers = [
        'Content-Type: application/json',
        'X-Cache-Secret: ' . (defined('CACHE_WEBHOOK_SECRET') ? CACHE_WEBHOOK_SECRET : ''),
    ];

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 2,
            CURLOPT_CONNECTTIMEOUT => 2,
        ]);
        @curl_exec($ch);
        @curl_close($ch);
    }
}

function uploadFile(array $file_arr, string $target_dir, string $relative_dir, array $allowed_types, int $max_size) {
    if (($file_arr['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return false;
    if (($file_arr['size'] ?? 0) > $max_size) return false;

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file_arr['tmp_name']) ?: ($file_arr['type'] ?? '');
    if (!in_array($mime, $allowed_types, true) && !in_array($file_arr['type'] ?? '', $allowed_types, true)) {
        return false;
    }

    if (!is_dir($target_dir) && !mkdir($target_dir, 0775, true)) return false;

    $extension = strtolower(pathinfo($file_arr['name'], PATHINFO_EXTENSION));
    $safe_ext = preg_replace('/[^a-z0-9]/', '', $extension);
    $new_filename = hash('sha256', microtime(true) . random_bytes(8) . $file_arr['name']) . '.' . $safe_ext;
    $target_file = rtrim($target_dir, '/') . '/' . $new_filename;

    if (move_uploaded_file($file_arr['tmp_name'], $target_file)) {
        return rtrim($relative_dir, '/') . '/' . $new_filename;
    }
    return false;
}

function deleteFile(string $relative_path, string $root_path): bool {
    if (empty($relative_path)) return true;
    $absolute_path = realpath($root_path . ltrim($relative_path, '/'));
    $uploads_root = realpath($root_path . 'uploads');
    if ($absolute_path && $uploads_root && strpos($absolute_path, $uploads_root) === 0 && file_exists($absolute_path)) {
        return unlink($absolute_path);
    }
    return true;
}

function getMetricCount(string $table, PDO $pdo): int {
    static $allowed = [
        'master', 'association_mentors', 'users', 'committees', 'committee_members',
        'activities', 'chief_guests', 'awards', 'placements', 'gallery',
        'intro_media_slider', 'announcements', 'marquee_announcements',
        'testimonials', 'contact_submissions', 'partners', 'question_papers', 'social_links',
    ];
    if (!in_array($table, $allowed, true)) return 0;
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM `$table`");
        return (int)($stmt ? $stmt->fetchColumn() : 0);
    } catch (PDOException $e) {
        return 0;
    }
}

function getSetting(PDO $pdo, string $key, string $default = ''): string {
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM app_settings WHERE setting_key = ? LIMIT 1");
        $stmt->execute([$key]);
        $val = $stmt->fetchColumn();
        return $val !== false && $val !== null ? (string)$val : $default;
    } catch (PDOException $e) {
        return $default;
    }
}
