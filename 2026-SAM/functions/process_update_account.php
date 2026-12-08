<?php

include __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $new_email = $_POST['email'];

    if (!empty($new_email)) {
        $stmt = $conn->prepare("UPDATE users SET email = ? WHERE user_id = ?");
        $stmt->execute([$new_email, $user_id]);
    }

    header("Location: ../account.php?success=account_updated");
    exit();
}
