<?php
//General includes
include __DIR__ . '/config.php';

$page_title = "Sign In";

//Lets include the header
include __DIR__ . '/templates/header.php';
?>

<?php if (isset($_GET['error'])) {
    $error = $_GET['error'];
    if ($error === 'invalid_credentials') {
        echo "<p style='color: red;'>Invalid email or password. Please try again.</p>";
    }
}
?>
<form action="functions/process_sign_in.php" method="POST">
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required><br><br>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required><br><br>

    <input type="submit" value="Sign In">
</form>
<?php
//Lets include the footer
include __DIR__ . '/templates/footer.php';