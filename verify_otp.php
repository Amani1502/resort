
<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['message' => 'POST required.'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);
$phone = preg_replace('/[\s()-]/', '', (string)($data['phone'] ?? ''));
$otp = (string)($data['otp'] ?? '');

if (
    empty($_SESSION['otp_hash']) ||
    empty($_SESSION['otp_phone']) ||
    empty($_SESSION['otp_expires'])
) {
    jsonResponse(['message' => 'Request a new OTP first.'], 400);
}

if (time() > (int)$_SESSION['otp_expires']) {
    unset($_SESSION['otp_hash'], $_SESSION['otp_phone'], $_SESSION['otp_expires']);
    jsonResponse(['message' => 'OTP expired. Request a new code.'], 400);
}

if (++$_SESSION['otp_attempts'] > 5) {
    unset($_SESSION['otp_hash'], $_SESSION['otp_phone'], $_SESSION['otp_expires']);
    jsonResponse(['message' => 'Too many attempts. Request a new OTP.'], 429);
}

if (
    !hash_equals((string)$_SESSION['otp_phone'], $phone) ||
    !preg_match('/^[0-9]{6}$/', $otp) ||
    !password_verify($otp, (string)$_SESSION['otp_hash'])
) {
    jsonResponse(['message' => 'Incorrect verification code. Try again.'], 400);
}

session_regenerate_id(true);
$_SESSION['guest_logged_in'] = true;
$_SESSION['guest_phone'] = $phone;

unset(
    $_SESSION['otp_hash'],
    $_SESSION['otp_phone'],
    $_SESSION['otp_expires'],
    $_SESSION['otp_attempts'],
    $_SESSION['otp_sent_at']
);

jsonResponse([
    'success' => true,
    'phone' => $phone,
    'message' => 'Phone number verified.'
]);
