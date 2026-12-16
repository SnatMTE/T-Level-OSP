<?php
//General includes
include __DIR__ . '/../config.php';


$page_title = "Admin";

//Lets include the header
include __DIR__ . '/../templates/header.php';
?>

<?php
    if (!is_admin()) {
        header("Location: ../index.php?error=access_denied");
        exit();
    }
?>
<div class="book-container">
    <div class="book-image">
        <?php
        if (isset($_GET['user_id'])) {
            $user_id = $_GET['user_id'];
            $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                echo "<h3>Viewing: " . htmlspecialchars($user['email']) . "</h3>";
                echo "<p>User ID: " . htmlspecialchars($user['user_id']) . "</p>";
            ?>
            <form method="POST" actions="../functions/admin/process_delete_user.php">
                <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user['user_id']); ?>">
                <button type="submit" onclick="return confirm('Are you sure you want to delete this user?');">Delete User</button>
            </form>
            <?php
                } else {
                echo "<p>User not found.</p>";
            }
        } else {
            echo "<p>No user selected.</p>";
        }
    ?>


<?php
//Lets include the footer
include __DIR__ . '/../templates/footer.php';