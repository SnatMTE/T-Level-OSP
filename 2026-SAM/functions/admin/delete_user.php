<?php

include __DIR__ . '/../../config.php';

if (!is_admin()) {
    header("Location: ../../index.php?error=access_denied");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];

    $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);

    header("Location: ../../admin/index.php?success=user_deleted");
    exit();
} else {
    header("Location: ../../index.php?error=invalid_request");
    exit();
}
