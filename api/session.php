<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$g = current_guest();
json_out([
    'csrf'          => csrf_token(),
    'user'          => $g ? ['name' => $g['name'], 'phone' => pretty_phone($g['phone']), 'rawPhone' => $g['phone']] : null,
    'requireLogin'  => REQUIRE_LOGIN_FOR_ENQUIRY,
    'owner'         => OWNER_WHATSAPP,
]);
