<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/whatsapp.php';
require_post_csrf();

$d     = read_json();
$name  = trim((string)($d['name'] ?? ''));
$phone = normalize_phone((string)($d['phone'] ?? ''));
$pass  = (string)($d['password'] ?? '');

if (mb_strlen($name) < 2 || mb_strlen($name) > 80) json_out(['message' => 'Please enter your full name.'], 422);
if (!$phone)                                       json_out(['message' => 'Enter a valid mobile number (10 digits, or with country code).'], 422);
if (strlen($pass) < 6 || strlen($pass) > 72)       json_out(['message' => 'Password must be at least 6 characters.'], 422);

$st = db()->prepare('SELECT 1 FROM guests WHERE phone = ?');
$st->execute([$phone]);
if ($st->fetch()) json_out(['message' => 'This mobile number is already registered. Please log in.'], 409);

db()->prepare('INSERT INTO guests (name, phone, password, last_login) VALUES (?,?,?,CURRENT_TIMESTAMP)')
    ->execute([$name, $phone, password_hash($pass, PASSWORD_DEFAULT)]);
session_regenerate_id(true);
$_SESSION['guest_id'] = (int)db()->lastInsertId();

notify_owner('register', "🆕 *New guest registered* – " . SITE_NAME . "\n"
    . "Name: $name\nMobile: " . pretty_phone($phone) . "\nTime: " . date('d M Y, h:i A'));

json_out(['success' => true, 'csrf' => csrf_token(), 'user' => ['name' => $name, 'phone' => pretty_phone($phone), 'rawPhone' => $phone], 'message' => 'Account created. Welcome!']);
