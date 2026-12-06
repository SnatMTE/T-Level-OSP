<?php

include __DIR__ . '/../config.php';
// Check if we are actually POSTing stuff
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if user exists
    $user = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $user->execute([$email]);
    $user = $user->fetch();

    // If user exist, check if password is correct
    if ($user && password_verify($password, $user['password_hash'])) {
        // Set session variables and redirect to home page
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['user_role'] = $user['role'];
        header("Location: ../index.php");
        exit();
    } else {
        // Invalid credentials
        header("Location: ../sign-in.php?error=invalid_credentials");
        exit();
    }

 }
