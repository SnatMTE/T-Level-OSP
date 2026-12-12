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
$dateInput = isset($_POST['starts_at']) ? (string) $_POST['starts_at'] : '';
$date = DateTime::createFromFormat('!Y-m-d\TH:i', $dateInput);
$dateErrors = DateTime::getLastErrors();
$dateIsValid = $date !== false
    && ($dateErrors === false || ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0))
    && $date->format('Y-m-d\TH:i') === $dateInput;
$duration = filter_var(
    isset($_POST['duration']) ? $_POST['duration'] : null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1, 'max_range' => 65535]]
);
$price = isset($_POST['price']) ? (string) $_POST['price'] : '';

if (!$dateIsValid || $duration === false || !preg_match('/^\d{1,4}(?:\.\d{1,2})?$/', $price)) {
    header('Location: /book.php?error=invalid_slot');
    exit();
}

$startsAt = $date->format('Y-m-d H:i:s');

$insertSlotStmt = $conn->prepare(
    'INSERT INTO pt_slots (trainer_id, starts_at, duration, price)
     SELECT ?, ?, ?, ? WHERE ? > CURRENT_TIMESTAMP'
);
$insertSlotStmt->execute([$userId, $startsAt, $duration, $price, $startsAt]);

if ($insertSlotStmt->rowCount() !== 1) {
    header('Location: /book.php?error=slot_in_past');
    exit();
}

header('Location: /book.php?success=slot_created');
exit();
