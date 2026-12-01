
<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['message' => 'POST required.'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);
$phone = preg_replace('/[\s()-]/', '', (string)($data['phone'] ?? ''));

if (!preg_match('/^\+[1-9][0-9]{7,14}$/', $phone)) {
    jsonResponse([
        'message' => 'Enter your phone number in international format, for example +919876543210.'
    ], 422);
}

// Basic per-session cooldown to limit repeated OTP requests.
if (!empty($_SESSION['otp_sent_at']) && time() - $_SESSION['otp_sent_at'] < 60) {
    jsonResponse(['message' => 'Please wait 60 seconds before requesting another code.'], 429);
}

if (!SMS_OTP_ENABLED) {
    jsonResponse([
        'message' => 'SMS OTP is not configured yet. Add your SMS provider credentials in config.php and enable SMS_OTP_ENABLED.'
    ], 503);
}

if (
    str_contains(TWILIO_ACCOUNT_SID, 'YOUR_') ||
    str_contains(TWILIO_AUTH_TOKEN, 'YOUR_') ||
    str_contains(TWILIO_FROM_NUMBER, 'YOUR_')
) {
    jsonResponse(['message' => 'Add valid Twilio credentials in config.php first.'], 503);
}

$otp = (string)random_int(100000, 999999);
$payload = http_build_query([
    'To' => $phone,
    'From' => TWILIO_FROM_NUMBER,
    'Body' => 'Your Blue Horizon verification code is ' . $otp . '. It expires in 5 minutes. Do not share it.'
]);

$url = 'https://api.twilio.com/2010-04-01/Accounts/' .
    TWILIO_ACCOUNT_SID . '/Messages.json';

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_USERPWD => TWILIO_ACCOUNT_SID . ':' . TWILIO_AUTH_TOKEN,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 15
]);

$response = curl_exec($ch);
$httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

if ($response === false || $httpCode < 200 || $httpCode >= 300) {
    error_log('SMS provider error: ' . $curlError . ' / HTTP ' . $httpCode);
    jsonResponse(['message' => 'The SMS provider could not send the code. Try again later.'], 502);
}

$_SESSION['otp_phone'] = $phone;
$_SESSION['otp_hash'] = password_hash($otp, PASSWORD_DEFAULT);
$_SESSION['otp_expires'] = time() + 300;
$_SESSION['otp_attempts'] = 0;
$_SESSION['otp_sent_at'] = time();

jsonResponse(['success' => true, 'message' => 'OTP sent by SMS. Check your phone.']);
