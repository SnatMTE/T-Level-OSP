<?php
include __DIR__ . '/../config.php';
// Check if we are actually POSTing stuff
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        header("Location: ../join.php?error=password_mismatch");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (email, password_hash) VALUES (?, ?)");
    $stmt->execute([$email, $hashed_password]);

    $user_id = $conn->lastInsertId();

    $stmt = $conn->prepare("SELECT role FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $user_role = $stmt->fetch(PDO::FETCH_ASSOC);

    $_SESSION['user_id'] = $user_id;
    $_SESSION['user_role'] = $user_role['role'];

    header("Location: ../index.php?success=account_created");
    exit();
}
