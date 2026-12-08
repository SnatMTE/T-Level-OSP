<?php
//General includes
include __DIR__ . '/config.php';


$page_title = "Accounts";

//Lets include the header
include __DIR__ . '/templates/header.php';

    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<form method="POST" action="functions/process_update_account.php">
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
    <br>
    <button type="submit">Update Account</button>

<?php
//Lets include the footer
include __DIR__ . '/templates/footer.php';
