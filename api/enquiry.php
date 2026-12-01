<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/whatsapp.php';
require_once __DIR__ . '/../includes/data.php';
require_post_csrf();

$guest = current_guest();
if (REQUIRE_LOGIN_FOR_ENQUIRY && !$guest) json_out(['message' => 'Please log in to send your enquiry.', 'needLogin' => true], 401);

$d        = read_json();
$name     = trim((string)($d['name'] ?? ''));
$phone    = normalize_phone((string)($d['phone'] ?? ''));
$email    = trim((string)($d['email'] ?? ''));
$checkin  = (string)($d['checkin'] ?? '');
$checkout = (string)($d['checkout'] ?? '');
$guests   = (string)($d['guests'] ?? '2');
$room     = (string)($d['room'] ?? '');
$meal     = (string)($d['meal'] ?? $DATA['mealPlans'][0]);
$message  = trim((string)($d['message'] ?? ''));

if (mb_strlen($name) < 2 || mb_strlen($name) > 80) json_out(['message' => 'Enter your name.'], 422);
if (!$phone)                                       json_out(['message' => 'Enter a valid mobile number.'], 422);
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) json_out(['message' => 'Enter a valid email or leave it empty.'], 422);

$a = DateTime::createFromFormat('!Y-m-d', $checkin);
$b = DateTime::createFromFormat('!Y-m-d', $checkout);
if (!$a || !$b || $a->format('Y-m-d') !== $checkin || $b->format('Y-m-d') !== $checkout
    || $a < new DateTime('today') || $b <= $a) {
    json_out(['message' => 'Choose a valid check-in (today or later) and a later check-out date.'], 422);
}
$rooms = array_column($DATA['rooms'], 'name');
if (!in_array($room, $rooms, true))                     json_out(['message' => 'Choose a valid room.'], 422);
if (!in_array($guests, $DATA['guestOptions'], true))    json_out(['message' => 'Choose the number of guests.'], 422);
if (!in_array($meal, $DATA['mealPlans'], true))         json_out(['message' => 'Choose a meal plan.'], 422);
if (mb_strlen($message) > 1000)                         json_out(['message' => 'Special requests are too long (max 1000 characters).'], 422);

$ref = 'BH' . date('ymd') . strtoupper(bin2hex(random_bytes(2)));
db()->prepare('INSERT INTO enquiries (reference, guest_id, name, phone, email, checkin, checkout, guests, room, meal_plan, message)
               VALUES (?,?,?,?,?,?,?,?,?,?,?)')
    ->execute([$ref, $guest['id'] ?? null, $name, $phone, $email ?: null, $checkin, $checkout, $guests, $room, $meal, $message ?: null]);
$id = (int)db()->lastInsertId();

$nights = (int)$a->diff($b)->days;
$text = "🌴 *New Enquiry* – " . SITE_NAME . "\n"
      . "Ref: $ref\n"
      . "Name: $name\n"
      . "Mobile: " . pretty_phone($phone) . "\n"
      . ($email ? "Email: $email\n" : '')
      . "Stay: " . $a->format('d M Y') . " → " . $b->format('d M Y') . " ($nights night" . ($nights > 1 ? 's' : '') . ")\n"
      . "Guests: $guests\n"
      . "Room: $room\n"
      . "Meals: $meal\n"
      . ($message ? "Requests: $message\n" : '')
      . "Received: " . date('d M Y, h:i A');

$wa = notify_owner('enquiry', $text);
db()->prepare('UPDATE enquiries SET wa_status = ? WHERE id = ?')->execute([$wa['sent'] ? 'sent' : 'not_sent', $id]);

json_out([
    'success'   => true,
    'reference' => $ref,
    'whatsapp'  => ['sent' => $wa['sent'], 'link' => $wa['sent'] ? null : $wa['link']],
    'message'   => 'Your enquiry has been received.',
], 201);
