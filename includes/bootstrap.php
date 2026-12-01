<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
date_default_timezone_set(TIMEZONE);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'path' => '/']);
    session_start();
}

/* ---------- small helpers ---------- */
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function json_out(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function read_json(): array
{
    $d = json_decode(file_get_contents('php://input') ?: '', true);
    return is_array($d) ? $d : [];
}

function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }

function require_post_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['message' => 'POST required.'], 405);
    $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals(csrf_token(), $sent)) json_out(['message' => 'Session expired. Please refresh the page.'], 419);
}

/** "98765 43210", "+91 98765-43210", "09876543210" → "919876543210". Returns null if invalid. */
function normalize_phone(string $p): ?string
{
    $d = preg_replace('/\D+/', '', $p);
    if (preg_match('/^[6-9]\d{9}$/', $d))        return '91' . $d;          // Indian mobile
    if (preg_match('/^0[6-9]\d{9}$/', $d))       return '91' . substr($d, 1);
    if (preg_match('/^[1-9]\d{10,14}$/', $d))    return $d;                 // already with country code
    return null;
}

function pretty_phone(string $digits): string
{
    if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
        return '+91 ' . substr($digits, 2, 5) . ' ' . substr($digits, 7);
    }
    return '+' . $digits;
}

function current_guest(): ?array
{
    if (empty($_SESSION['guest_id'])) return null;
    $st = db()->prepare('SELECT id, name, phone FROM guests WHERE id = ?');
    $st->execute([$_SESSION['guest_id']]);
    return $st->fetch() ?: null;
}

/* ---------- database (SQLite, created automatically) ---------- */
function db(): PDO
{
    static $pdo = null;
    if ($pdo) return $pdo;

    if (!is_dir(dirname(DB_FILE))) mkdir(dirname(DB_FILE), 0777, true);
    $pdo = new PDO('sqlite:' . DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');

    $pdo->exec("
    CREATE TABLE IF NOT EXISTS guests (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      name TEXT NOT NULL,
      phone TEXT NOT NULL UNIQUE,
      password TEXT NOT NULL,
      created_at TEXT DEFAULT CURRENT_TIMESTAMP,
      last_login TEXT
    );
    CREATE TABLE IF NOT EXISTS enquiries (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      reference TEXT NOT NULL UNIQUE,
      guest_id INTEGER REFERENCES guests(id) ON DELETE SET NULL,
      name TEXT NOT NULL,
      phone TEXT NOT NULL,
      email TEXT,
      checkin TEXT NOT NULL,
      checkout TEXT NOT NULL,
      guests TEXT NOT NULL,
      room TEXT NOT NULL,
      meal_plan TEXT NOT NULL,
      message TEXT,
      wa_status TEXT NOT NULL DEFAULT 'pending',
      created_at TEXT DEFAULT CURRENT_TIMESTAMP
    );
    CREATE TABLE IF NOT EXISTS notifications (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      kind TEXT NOT NULL,
      body TEXT NOT NULL,
      via TEXT,
      status TEXT NOT NULL,
      created_at TEXT DEFAULT CURRENT_TIMESTAMP
    );");
    return $pdo;
}
