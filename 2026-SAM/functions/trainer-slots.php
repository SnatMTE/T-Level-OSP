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

if (!is_trainer()) {
    header('Location: /book.php?error=access_denied');
    exit();
}

$userId = (int) $_SESSION['user_id'];
$startsAt = $_POST['starts_at'];
$duration = $_POST['duration'];
$price = $_POST['price'];

$insertSlotStmt = $conn->prepare(
    'INSERT INTO pt_slots (trainer_id, starts_at, duration, price) VALUES (?, ?, ?, ?)'
);
$insertSlotStmt->execute([$userId, $startsAt, $duration, $price]);

header('Location: /book.php?success=slot_created');
exit();
