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

    isset($_GET['success']) && $_GET['success'] === 'user_deleted' ? print("<p style='color: green;'>User has been deleted successfully.</p>") : null;
    isset($_GET['error']) && $_GET['error'] === 'cannot_delete_self' ? print("<p style='color: red;'>You cannot delete your own account.</p>") : null;  
?>
<div class="book-container">
    <div class="book-image">
        <h3>Users</h3>
        <table>
            <tr>
                <th>User ID</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
            <?php
            $stmt = $conn->prepare("SELECT * FROM users");
            $stmt->execute();
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($users as $user) {
                echo "<tr>";
                echo "<td><a href='view_user.php?user_id=" . htmlspecialchars($user['user_id']) . "'>" . htmlspecialchars($user['user_id']) . "</a></td>";
                echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                echo "<td>" . htmlspecialchars($user['role']) . "</td>";
                echo "<td><a href='view_user.php?user_id=" . htmlspecialchars($user['user_id']) . "'>View</a> | <a href='edit_user.php?user_id=" . htmlspecialchars($user['user_id']) . "'>Edit</a> | <a href='/functions/admin/delete_user.php?user_id=" . htmlspecialchars($user['user_id']) . "'>Delete</a></td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
</div>


<?php
//Lets include the footer
include __DIR__ . '/../templates/footer.php';