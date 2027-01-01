<?php
/**
 * public_html/media_api.php — Hostinger-grade Durable File & Media Manager API
 * Provides hPanel-style folder browsing, mkdir, rename, delete, single re-upload,
 * bulk multi-image upload, and full folder upload (preserving subfolders).
 * Runs directly on Hostinger public_html/uploads/ with ZERO ephemeral storage loss.
 */

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Media-Key');
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Configure upload key via environment variable or match CRM VITE_MEDIA_KEY
$MEDIA_KEY = getenv('ASCA_MEDIA_KEY') ?: 'asca-media-sync-2026';
$providedKey = $_SERVER['HTTP_X_MEDIA_KEY'] ?? ($_GET['key'] ?? ($_POST['key'] ?? ''));

// Require either matching X-Media-Key OR a Bearer JWT token
$authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
$hasBearer = stripos($authHeader, 'Bearer ') === 0 && strlen(trim(substr($authHeader, 7))) > 20;

if (!$hasBearer && (!is_string($providedKey) || !hash_equals($MEDIA_KEY, $providedKey))) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized media API access.']);
    exit;
}

$UPLOAD_ROOT = __DIR__ . '/uploads';
if (!is_dir($UPLOAD_ROOT)) {
    @mkdir($UPLOAD_ROOT, 0755, true);
}
$REAL_ROOT = realpath($UPLOAD_ROOT);
if ($REAL_ROOT === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Uploads root directory unavailable.']);
    exit;
}

$ALLOWED_EXT = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'mp4', 'webm', 'pdf', 'json'];

function protocolBaseUrl(): string {
    $proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
             (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    return $proto . '://' . $host . ($dir ? $dir : '');
}

function sanitizeRelPath(string $rel): string {
    $rel = str_replace('\\', '/', trim($rel));
    $rel = ltrim($rel, '/');
    $parts = [];
    foreach (explode('/', $rel) as $seg) {
        if ($seg === '' || $seg === '.') continue;
        if ($seg === '..') return '__INVALID__';
        // Allow alphanumeric, dash, underscore, space, dot
        $clean = preg_replace('/[^a-zA-Z0-9._\-\s]/', '_', $seg);
        if ($clean !== '') $parts[] = $clean;
    }
    return implode('/', $parts);
}

function safeTargetPath(string $realRoot, string $rel, bool $mustExist = false) {
    $clean = sanitizeRelPath($rel);
    if ($clean === '__INVALID__') return false;
    $full = $realRoot . ($clean !== '' ? DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $clean) : '');
    if ($mustExist) {
        $real = realpath($full);
        if ($real === false) return false;
        if (strpos($real, $realRoot) !== 0) return false;
        return $real;
    }
    $parent = dirname($full);
    if (!is_dir($parent)) @mkdir($parent, 0755, true);
    $realParent = realpath($parent);
    if ($realParent === false || strpos($realParent, $realRoot) !== 0) return false;
    return $realParent . DIRECTORY_SEPARATOR . basename($full);
}

function dirStats(string $dir): array {
    $files = 0; $folders = 0; $bytes = 0;
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($it as $item) {
        if ($item->isDir()) $folders++;
        else { $files++; $bytes += $item->getSize(); }
    }
    return ['files' => $files, 'folders' => $folders, 'bytes' => $bytes];
}

function rrmdir(string $dir): bool {
    if (!is_dir($dir)) return false;
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($it as $item) {
        if ($item->isDir()) @rmdir($item->getRealPath());
        else @unlink($item->getRealPath());
    }
    return @rmdir($dir);
}

function readJsonBody(): array {
    $raw = file_get_contents('php://input');
    if (!$raw) return [];
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

$action = $_GET['action'] ?? ($_POST['action'] ?? 'list');
$baseUrl = protocolBaseUrl();

try {
    if ($action === 'info') {
        echo json_encode([
            'success' => true,
            'data' => [
                'baseUrl' => $baseUrl,
                'stats' => dirStats($REAL_ROOT),
                'allowedExtensions' => $ALLOWED_EXT,
            ],
        ]);
        exit;
    }

    if ($action === 'list') {
        $rel = sanitizeRelPath($_GET['path'] ?? '');
        if ($rel === '__INVALID__') throw new Exception('Invalid folder path.');
        $target = safeTargetPath($REAL_ROOT, $rel, true);
        if ($target === false || !is_dir($target)) {
            $target = $REAL_ROOT;
            $rel = '';
        }

        $folders = [];
        $files = [];
        $entries = scandir($target) ?: [];
        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..') continue;
            $full = $target . DIRECTORY_SEPARATOR . $entry;
            $entryRel = $rel !== '' ? "$rel/$entry" : $entry;
            if (is_dir($full)) {
                $childCount = count(array_diff(scandir($full) ?: [], ['.', '..']));
                $folders[] = [
                    'name' => $entry,
                    'path' => $entryRel,
                    'items' => $childCount,
                    'modified' => date('c', filemtime($full)),
                ];
            } else {
                $ext = strtolower(pathinfo($entry, PATHINFO_EXTENSION));
                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'], true);
                $isVideo = in_array($ext, ['mp4', 'webm'], true);
                $files[] = [
                    'name' => $entry,
                    'path' => $entryRel,
                    'relativeUrl' => 'uploads/' . $entryRel,
                    'url' => $baseUrl . '/uploads/' . implode('/', array_map('rawurlencode', explode('/', $entryRel))),
                    'size' => filesize($full),
                    'ext' => $ext,
                    'kind' => $isImage ? 'image' : ($isVideo ? 'video' : ($ext === 'pdf' ? 'pdf' : 'file')),
                    'modified' => date('c', filemtime($full)),
                ];
            }
        }
        usort($folders, fn($a, $b) => strcasecmp($a['name'], $b['name']));
        usort($files, fn($a, $b) => strcasecmp($a['name'], $b['name']));

        echo json_encode([
            'success' => true,
            'data' => [
                'currentPath' => $rel,
                'folders' => $folders,
                'files' => $files,
                'baseUrl' => $baseUrl,
                'stats' => dirStats($REAL_ROOT),
            ],
        ]);
        exit;
    }

    if ($action === 'mkdir') {
        $body = array_merge($_POST, readJsonBody());
        $parentRel = sanitizeRelPath($body['parent'] ?? '');
        $name = sanitizeRelPath($body['name'] ?? '');
        if ($parentRel === '__INVALID__' || $name === '' || $name === '__INVALID__') {
            throw new Exception('Valid folder name is required.');
        }
        $fullRel = $parentRel !== '' ? "$parentRel/$name" : $name;
        $target = safeTargetPath($REAL_ROOT, $fullRel, false);
        if ($target === false) throw new Exception('Invalid folder destination.');
        if (!is_dir($target) && !@mkdir($target, 0755, true)) {
            throw new Exception('Could not create folder.');
        }
        echo json_encode(['success' => true, 'message' => 'Folder created.', 'data' => ['path' => $fullRel]]);
        exit;
    }

    if ($action === 'upload') {
        $baseFolder = sanitizeRelPath($_POST['folder'] ?? '');
        if ($baseFolder === '__INVALID__') throw new Exception('Invalid target folder.');
        $overwrite = ($_POST['overwrite'] ?? '1') === '1';

        if (empty($_FILES['files'])) {
            throw new Exception('No files selected for upload.');
        }

        $relPaths = isset($_POST['relativePaths']) && is_array($_POST['relativePaths'])
            ? $_POST['relativePaths'] : [];

        $names = is_array($_FILES['files']['name']) ? $_FILES['files']['name'] : [$_FILES['files']['name']];
        $tmpNames = is_array($_FILES['files']['tmp_name']) ? $_FILES['files']['tmp_name'] : [$_FILES['files']['tmp_name']];
        $errors = is_array($_FILES['files']['error']) ? $_FILES['files']['error'] : [$_FILES['files']['error']];
        $sizes = is_array($_FILES['files']['size']) ? $_FILES['files']['size'] : [$_FILES['files']['size']];

        $uploaded = [];
        $skipped = [];
        $count = count($names);

        for ($i = 0; $i < $count; $i++) {
            if (($errors[$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                $skipped[] = ['name' => $names[$i], 'reason' => 'Upload error code ' . ($errors[$i] ?? -1)];
                continue;
            }
            $origName = $names[$i];
            $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
            if (!in_array($ext, $ALLOWED_EXT, true)) {
                $skipped[] = ['name' => $origName, 'reason' => "Unsupported extension .$ext"];
                continue;
            }
            if (($sizes[$i] ?? 0) > 80 * 1024 * 1024) {
                $skipped[] = ['name' => $origName, 'reason' => 'Exceeds 80 MB limit'];
                continue;
            }

            // Preserve folder structure when uploading a directory (webkitdirectory)
            $subRel = sanitizeRelPath($relPaths[$i] ?? $origName);
            if ($subRel === '' || $subRel === '__INVALID__') $subRel = sanitizeRelPath($origName);
            $destRel = $baseFolder !== '' ? "$baseFolder/$subRel" : $subRel;

            $destPath = safeTargetPath($REAL_ROOT, $destRel, false);
            if ($destPath === false) {
                $skipped[] = ['name' => $origName, 'reason' => 'Invalid destination path'];
                continue;
            }
            $dir = dirname($destPath);
            if (!is_dir($dir)) @mkdir($dir, 0755, true);

            if (!$overwrite && file_exists($destPath)) {
                $base = pathinfo($destPath, PATHINFO_FILENAME);
                $destPath = $dir . DIRECTORY_SEPARATOR . $base . '_' . time() . '.' . $ext;
                $destRel = substr($destPath, strlen($REAL_ROOT) + 1);
                $destRel = str_replace('\\', '/', $destRel);
            }

            if (move_uploaded_file($tmpNames[$i], $destPath)) {
                $uploaded[] = [
                    'name' => basename($destPath),
                    'path' => $destRel,
                    'relativeUrl' => 'uploads/' . $destRel,
                    'url' => $baseUrl . '/uploads/' . implode('/', array_map('rawurlencode', explode('/', $destRel))),
                    'size' => filesize($destPath),
                ];
            } else {
                $skipped[] = ['name' => $origName, 'reason' => 'Failed to save file on server'];
            }
        }

        echo json_encode([
            'success' => true,
            'message' => count($uploaded) . ' file(s) uploaded' . (count($skipped) ? ', ' . count($skipped) . ' skipped.' : '.'),
            'data' => ['uploaded' => $uploaded, 'skipped' => $skipped],
        ]);
        exit;
    }

    if ($action === 'rename') {
        $body = array_merge($_POST, readJsonBody());
        $oldRel = sanitizeRelPath($body['path'] ?? '');
        $newName = sanitizeRelPath($body['newName'] ?? '');
        if ($oldRel === '' || $oldRel === '__INVALID__' || $newName === '' || $newName === '__INVALID__') {
            throw new Exception('Valid path and new name are required.');
        }
        $oldFull = safeTargetPath($REAL_ROOT, $oldRel, true);
        if ($oldFull === false || $oldFull === $REAL_ROOT) throw new Exception('Item not found.');
        $newFull = dirname($oldFull) . DIRECTORY_SEPARATOR . basename($newName);
        if (!@rename($oldFull, $newFull)) throw new Exception('Rename failed.');
        echo json_encode(['success' => true, 'message' => 'Renamed successfully.']);
        exit;
    }

    if ($action === 'delete') {
        $body = array_merge($_POST, readJsonBody());
        $rel = sanitizeRelPath($body['path'] ?? '');
        if ($rel === '' || $rel === '__INVALID__') throw new Exception('Valid path required.');
        $target = safeTargetPath($REAL_ROOT, $rel, true);
        if ($target === false || $target === $REAL_ROOT) throw new Exception('Item not found or protected.');
        $ok = is_dir($target) ? rrmdir($target) : @unlink($target);
        if (!$ok) throw new Exception('Delete failed.');
        echo json_encode(['success' => true, 'message' => 'Deleted successfully.']);
        exit;
    }

    throw new Exception("Unknown action: $action");
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
