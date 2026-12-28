<?php
// public_html/includes/auth.php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/admin_credentials.php'; // Required for default check

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Attempts to log in a user with secure DB check and plaintext fallback.
 */
function loginUser($username, $password, $pdo) {
    // Ensure the users table exists (Auto-create if missing)
    try {
        $pdo->query("SELECT 1 FROM users LIMIT 1");
    } catch (PDOException $e) {
        if ($e->getCode() == '42S02' || $e->getCode() == '42S22') {
            $pdo->exec("CREATE TABLE IF NOT EXISTS `users` (
              `user_id` int(11) NOT NULL AUTO_INCREMENT,
              `username` varchar(100) NOT NULL UNIQUE,
              `password` varchar(255) NOT NULL,
              `email` varchar(255) DEFAULT NULL,
              `role` enum('admin','staff') DEFAULT 'staff',
              `created_at` timestamp NULL DEFAULT current_timestamp(),
              PRIMARY KEY (`user_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
        }
    }

    // 1. PRIMARY CHECK: Verify against the securely hashed password in the database
    $stmt = $pdo->prepare("SELECT user_id, username, password, role FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    $is_db_match = $user && password_verify($password, $user['password']);
    $is_default_match = ($username === ADMIN_DEFAULT_USERNAME && $password === ADMIN_DEFAULT_PASSWORD);

    if ($is_db_match) {
        // SUCCESS: Standard DB login
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        return true;
    }
    
    // 2. FALLBACK CHECK: If primary hash check failed, check default plaintext credentials.
    if ($is_default_match) {
        try {
            $new_password_hash = password_hash(ADMIN_DEFAULT_PASSWORD, PASSWORD_DEFAULT);
            
            if (!$user) {
                // User doesn't exist: Create the default admin user securely
                $sql = "INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, 'admin')";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([ADMIN_DEFAULT_USERNAME, $new_password_hash, 'admin@example.com']);
                $user = ['user_id' => $pdo->lastInsertId(), 'username' => ADMIN_DEFAULT_USERNAME, 'role' => 'admin'];
            } elseif (!$is_db_match) {
                // User exists but password didn't match: Update the database hash securely using the default password
                $sql = "UPDATE users SET password = ? WHERE user_id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$new_password_hash, $user['user_id']]);
            }
            
            // Log in the user after successful fallback/creation
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            return true;
            
        } catch (PDOException $e) {
            error_log("Failed to create/update default admin user: " . $e->getMessage());
            return false;
        }
    }
    
    return false;
}

function isAuthenticated() { return isset($_SESSION['user_id']); }
function isAdmin() { return isAuthenticated() && ($_SESSION['role'] === 'admin'); }

/**
 * Requires authentication and handles redirection.
 */
function requireAuth() {
    if (!isAuthenticated()) {
        header('Location: ' . ADMIN_URL . 'login.php');
        exit;
    }
}

/**
 * Requires admin role and handles redirection.
 */
function requireAdmin() {
    if (!isAdmin()) {
        header('Location: ' . ADMIN_URL . 'index.php');
        exit;
    }
}

function logoutUser() {
    session_unset();
    session_destroy();
    header('Location: ' . BASE_URL);
    exit;
}