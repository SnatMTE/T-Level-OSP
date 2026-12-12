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

$userId = (int) $_SESSION['user_id'];
$slotId = $_POST['pt_slot_id'];

$bookingStmt = $conn->prepare(
    "INSERT INTO bookings (user_id, class_session_id, pt_slot_id, status)
     VALUES (?, NULL, ?, 'booked')"
);
$bookingStmt->execute([$userId, $slotId]);

header('Location: /book.php?success=booking_created');
exit();
