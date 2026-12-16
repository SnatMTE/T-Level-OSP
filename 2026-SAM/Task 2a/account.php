<?php
//General includes
include __DIR__ . '/config.php';


$page_title = "Accounts";

//Lets include the header
include __DIR__ . '/templates/header.php';

    if (isset($_GET['success']) && $_GET['success'] === 'account_updated') {
        echo "<p style='color: green;'>Your account has been updated successfully.</p>";
    }

    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<form method="POST" action="functions/process_update_account.php">
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
    <br>
    <label for="password">New Password:</label>
    <input type="password" id="password" name="password">
    <br>
    <label for="confirm_password">Confirm New Password:</label>
    <input type="password" id="confirm_password" name="confirm_password">
    <br>
    <button type="submit">Update Account</button>

<?php
//Lets include the footer
include __DIR__ . '/templates/footer.php';