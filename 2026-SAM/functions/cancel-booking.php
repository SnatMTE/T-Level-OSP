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
$bookingId = $_POST['booking_id'];

$cancelStmt = $conn->prepare(
    "UPDATE bookings SET status = 'cancelled'
     WHERE booking_id = ? AND user_id = ? AND status = 'booked'"
);
$cancelStmt->execute([$bookingId, $userId]);

header('Location: /book.php?success=booking_cancelled');
exit();
