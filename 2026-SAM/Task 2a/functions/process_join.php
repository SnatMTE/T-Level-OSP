<?php
include __DIR__ . '/../config.php';
// Check if we are actually POSTing stuff
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

//var_dump($_POST);

    if ($password !== $confirm_password) {
        header("Location: ../join.php?error=password_mismatch");
        exit();
    } else {

    // Check if username exist
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user) {
        // User already exists
        echo "User with this email already exists.";
    } else {
        // User does not exist, proceed to insert
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (email, password_hash) VALUES (?, ?)");
        if ($stmt->execute([$email, $hashed_password])) {
        
            $user_id = $conn->lastInsertId();

            $stmt = $conn->prepare("SELECT role FROM users WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $user_role = $stmt->fetch(PDO::FETCH_ASSOC);

            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_role'] = $user_role['role'];

            header("Location: ../index.php?success=account_created");

        exit();
        } else {
            echo "Error: " . $stmt->error;
        }

    }
    }
}