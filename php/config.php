<?php
// php/config.php

// ── Database ──────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_NAME', 'industry_dashboards');
define('DB_USER', 'root');       
define('DB_PASS', '');           
define('DB_PORT', 3306);

// ── Google OAuth ──────────────────────────────────────────
define('GOOGLE_CLIENT_ID',     '175649034228-uv2ekf5sjnikklibr40oou68t0cmrubv.apps.googleusercontent.com');      // ← paste from Google Console
define('GOOGLE_CLIENT_SECRET', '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');  // ← paste from Google Console
define('GOOGLE_REDIRECT_URI',  'http://localhost/Library/php/google_callback.php'); // ← change to your URL

// ── PDO ───────────────────────────────────────────────────
function getPDO(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT .
                   ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'DB Connection failed: ' . $e->getMessage()]);
            exit;
        }
    }
    return $pdo;
}

// ── Session ───────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Helpers ───────────────────────────────────────────────
function json_out(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function require_admin(): void {
    if (empty($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
        json_out(['success' => false, 'message' => 'Unauthorized — Admin access required'], 401);
    }
}

function require_any_user(): void {
    if (empty($_SESSION['user_id'])) {
        json_out(['success' => false, 'message' => 'Unauthorized — Please login'], 401);
    }
}

function is_admin(): bool {
    return !empty($_SESSION['user_id']) && $_SESSION['user_role'] === 'admin';
}

function sanitize(string $val): string {
    return htmlspecialchars(trim($val), ENT_QUOTES, 'UTF-8');
}