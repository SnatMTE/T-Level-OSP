<?php
//General includes
include __DIR__ . '/config.php';

$page_title = "Join for free!";

//Lets include the header
include __DIR__ . '/templates/header.php';
?>

<?php 

if (isset($_GET['error'])) {
    $error = $_GET['error'];
    if ($error === 'password_mismatch') {
        echo "<p style='color: red;'>Passwords do not match. Please try again.</p>";
    }
}

?>
<form action="functions/process_join.php" method="POST">
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required><br><br>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required><br><br>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required><br><br>

    <label for="confirm_password">Confirm Password:</label>
    <input type="password" id="confirm_password" name="confirm_password" required><br><br>

    <input type="submit" value="Join">


<?php
//Lets include the footer
include __DIR__ . '/templates/footer.php';