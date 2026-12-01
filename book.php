
<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['message' => 'POST required.'], 405);
}

try {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        jsonResponse(['message' => 'Invalid request data.'], 400);
    }

    $name = trim((string)($data['name'] ?? ''));
    $phone = trim((string)($data['phone'] ?? ''));
    $checkin = (string)($data['checkin'] ?? '');
    $checkout = (string)($data['checkout'] ?? '');
    $guests = (string)($data['guests'] ?? '2');
    $room = (string)($data['room'] ?? '');
    $message = trim((string)($data['message'] ?? ''));

    if ($name === '' || mb_strlen($name) > 100) {
        jsonResponse(['message' => 'Enter a valid name.'], 422);
    }

    if (!preg_match('/^[0-9+ ()-]{8,20}$/', $phone)) {
        jsonResponse(['message' => 'Enter a valid mobile number.'], 422);
    }

    $date1 = DateTime::createFromFormat('!Y-m-d', $checkin);
    $date2 = DateTime::createFromFormat('!Y-m-d', $checkout);
    $today = new DateTime('today');

    if (
        !$date1 || !$date2 ||
        $date1->format('Y-m-d') !== $checkin ||
        $date2->format('Y-m-d') !== $checkout ||
        $date1 < $today || $date2 <= $date1
    ) {
        jsonResponse(['message' => 'Choose valid future check-in and check-out dates.'], 422);
    }

    $allowedRooms = ['Deluxe Room', 'Ocean View Suite', 'Private Pool Villa'];
    if (!in_array($room, $allowedRooms, true)) {
        jsonResponse(['message' => 'Choose a valid accommodation.'], 422);
    }

    $allowedGuests = ['1', '2', '3', '4', '5', '6+'];
    if (!in_array($guests, $allowedGuests, true)) {
        jsonResponse(['message' => 'Choose a valid guest count.'], 422);
    }

    if (mb_strlen($message) > 1500) {
        jsonResponse(['message' => 'Special requests are too long.'], 422);
    }

    $reference = 'BH' . date('ymd') . strtoupper(bin2hex(random_bytes(3)));

    $stmt = db()->prepare(
        'INSERT INTO booking_enquiries
        (reference_code, guest_name, phone, checkin, checkout, guests, room_type, special_requests)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );

    $stmt->execute([
        $reference, $name, $phone, $checkin, $checkout,
        $guests, $room, $message !== '' ? $message : null
    ]);

    jsonResponse([
        'success' => true,
        'reference' => $reference,
        'message' => 'Booking enquiry saved.'
    ], 201);

} catch (Throwable $e) {
    error_log('Booking error: ' . $e->getMessage());
    jsonResponse(['message' => 'Server error. Check the PHP error log and database configuration.'], 500);
}
