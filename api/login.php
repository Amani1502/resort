<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/whatsapp.php';
require_post_csrf();

// simple brute-force protection: 5 wrong tries → wait 60 seconds
if (($_SESSION['fail_count'] ?? 0) >= 5 && time() - ($_SESSION['fail_time'] ?? 0) < 60) {
    json_out(['message' => 'Too many attempts. Please wait a minute and try again.'], 429);
}

$d     = read_json();
$phone = normalize_phone((string)($d['phone'] ?? ''));
$pass  = (string)($d['password'] ?? '');

$guest = null;
if ($phone) {
    $st = db()->prepare('SELECT * FROM guests WHERE phone = ?');
    $st->execute([$phone]);
    $guest = $st->fetch() ?: null;
}
if (!$guest || !password_verify($pass, $guest['password'])) {
    $_SESSION['fail_count'] = ($_SESSION['fail_count'] ?? 0) + 1;
    $_SESSION['fail_time']  = time();
    json_out(['message' => 'Wrong mobile number or password.'], 401);
}

session_regenerate_id(true);
$_SESSION['guest_id'] = (int)$guest['id'];
unset($_SESSION['fail_count'], $_SESSION['fail_time']);
db()->prepare('UPDATE guests SET last_login = CURRENT_TIMESTAMP WHERE id = ?')->execute([$guest['id']]);

if (NOTIFY_ON_LOGIN) {
    notify_owner('login', "🔐 *Guest login* – " . SITE_NAME . "\n"
        . "Name: {$guest['name']}\nMobile: " . pretty_phone($guest['phone']) . "\nTime: " . date('d M Y, h:i A'));
}

json_out(['success' => true, 'csrf' => csrf_token(), 'user' => ['name' => $guest['name'], 'phone' => pretty_phone($guest['phone']), 'rawPhone' => $guest['phone']], 'message' => 'Welcome back!']);
