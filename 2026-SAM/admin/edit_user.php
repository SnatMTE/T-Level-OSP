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

<form method="POST" action="../functions/admin/process_edit_user.php">
    <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($_GET['user_id']); ?>">
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required><br><br>
    <label for="role">Role:</label>
    <select id="role" name="role" required><br><br>
        <option value="user">User</option>
        <option value="admin">Admin</option>
    </select><br><br>
    <button type="submit">Update User</button>


<?php
//Lets include the footer
include __DIR__ . '/../templates/footer.php';