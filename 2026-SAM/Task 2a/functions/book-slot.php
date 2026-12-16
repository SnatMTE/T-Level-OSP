<?php
include __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /book.php?error=invalid_request');
    exit();
}

if (!is_logged_in()) {
    header('Location: /sign-in.php');
    exit();
}

if (!is_member()) {
    header('Location: /book.php?error=access_denied');
    exit();
}

$submittedToken = isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : '';
$sessionToken = isset($_SESSION['booking_csrf_token']) ? $_SESSION['booking_csrf_token'] : '';
if ($sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
    header('Location: /book.php?error=invalid_request');
    exit();
}

$userId = (int) $_SESSION['user_id'];
$slotId = filter_var(
    isset($_POST['pt_slot_id']) ? $_POST['pt_slot_id'] : null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);
if ($slotId === false) {
    header('Location: /book.php?error=slot_unavailable');
    exit();
}

$conn->beginTransaction();
$slotStmt = $conn->prepare(
    'SELECT pt_slot_id FROM pt_slots
     WHERE pt_slot_id = ? AND starts_at > CURRENT_TIMESTAMP
     FOR UPDATE'
);
$slotStmt->execute([$slotId]);
if (!$slotStmt->fetchColumn()) {
    $conn->rollBack();
    header('Location: /book.php?error=slot_unavailable');
    exit();
}

$activeBookingStmt = $conn->prepare(
    "SELECT booking_id FROM bookings WHERE pt_slot_id = ? AND status <> 'cancelled' LIMIT 1"
);
$activeBookingStmt->execute([$slotId]);
if ($activeBookingStmt->fetchColumn()) {
    $conn->rollBack();
    header('Location: /book.php?error=slot_unavailable');
    exit();
}

$bookingStmt = $conn->prepare(
    "INSERT INTO bookings (user_id, class_session_id, pt_slot_id, status)
     VALUES (?, NULL, ?, 'booked')"
);
$bookingStmt->execute([$userId, $slotId]);
$conn->commit();
header('Location: /book.php?success=booking_created');
exit();
