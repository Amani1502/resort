<?php
/*
|--------------------------------------------------------------------------
| Blue Horizon Beach Resort & Villas – SETTINGS (edit this file)
|--------------------------------------------------------------------------
*/

define('SITE_NAME',    'Blue Horizon Beach Resort & Villas');
define('TIMEZONE',     'Asia/Kolkata');

/* ---------- Resort contact (shown on the website) ---------- */
define('RESORT_PHONE_DISPLAY', '+91 78936 38990');
define('RESORT_EMAIL',         'stay@bluehorizon.example');          // change to your email
define('RESORT_ADDRESS',       'Beach Road, Your Town, Andhra Pradesh, India'); // change to real address
define('MAP_QUERY',            'Beach Road, Visakhapatnam');         // what Google Maps should search

/* ---------- WhatsApp: the owner number that receives every login / enquiry ---------- */
/* country code + number, no + or spaces  (91 = India) */
define('OWNER_WHATSAPP', '917893638990');

/*
 | AUTOMATIC WhatsApp sending needs ONE of the two options below.
 | If both are empty the website still works: after an enquiry it shows a
 | "Send on WhatsApp" button (the guest taps send) and saves everything in admin.php.
 |
 | OPTION 1 (FREE, easiest) – CallMeBot
 |   1. From the phone that has number 7893638990, send this WhatsApp message to +34 644 51 95 23 :
 |        I allow callmebot to send me messages
 |   2. CallMeBot replies with your API key. Paste it below.
 */
define('CALLMEBOT_APIKEY', '');

/*
 | OPTION 2 – Official WhatsApp Cloud API (Meta business account, approved template)
 |   Template body must contain exactly one variable, e.g.:  "Blue Horizon alert: {{1}}"
 */
define('WHATSAPP_CLOUD_ENABLED',   false);
define('WHATSAPP_PHONE_NUMBER_ID', '');
define('WHATSAPP_ACCESS_TOKEN',    '');
define('WHATSAPP_API_VERSION',     'v22.0');
define('WHATSAPP_TEMPLATE_NAME',   'booking_enquiry_notice');
define('WHATSAPP_TEMPLATE_LANG',   'en');

/* ---------- Behaviour ---------- */
define('REQUIRE_LOGIN_FOR_ENQUIRY', true);    // guests must sign in before sending an enquiry
define('NOTIFY_ON_LOGIN',           true);    // send a WhatsApp message to the owner on every guest login

/* ---------- Admin page (admin.php) ---------- */
define('ADMIN_PASSWORD', 'bluehorizon@123');  // CHANGE THIS before going live

/* ---------- Database (auto-created SQLite file – no MySQL needed) ---------- */
define('DB_FILE', __DIR__ . '/data/resort.sqlite');
