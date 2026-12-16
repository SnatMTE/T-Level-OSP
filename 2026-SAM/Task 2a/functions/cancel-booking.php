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
$bookingId = filter_var(
    isset($_POST['booking_id']) ? $_POST['booking_id'] : null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);
if ($bookingId === false) {
    header('Location: /book.php?error=booking_unavailable');
    exit();
}

$conn->beginTransaction();
$ownedBookingStmt = $conn->prepare(
    "SELECT pt_slot_id FROM bookings
     WHERE booking_id = ? AND user_id = ? AND status = 'booked'
     FOR UPDATE"
);
$ownedBookingStmt->execute([$bookingId, $userId]);
$slotId = $ownedBookingStmt->fetchColumn();
if (!$slotId) {
    $conn->rollBack();
    header('Location: /book.php?error=booking_unavailable');
    exit();
}

$slotStmt = $conn->prepare(
    'SELECT pt_slot_id FROM pt_slots
     WHERE pt_slot_id = ? AND starts_at > CURRENT_TIMESTAMP
     FOR UPDATE'
);
$slotStmt->execute([$slotId]);
if (!$slotStmt->fetchColumn()) {
    $conn->rollBack();
    header('Location: /book.php?error=booking_unavailable');
    exit();
}

$cancelStmt = $conn->prepare(
    "UPDATE bookings SET status = 'cancelled'
     WHERE booking_id = ? AND user_id = ? AND status = 'booked'"
);
$cancelStmt->execute([$bookingId, $userId]);
$conn->commit();
header('Location: /book.php?success=booking_cancelled');
exit();
