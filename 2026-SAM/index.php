<?php
//General includes
include __DIR__ . '/config.php';


$page_title = "Home";

//Lets include the header
include __DIR__ . '/templates/header.php';
?>

<?php
if (isset($_GET['success']) && $_GET['success'] === 'account_created') {
    echo "<p style='color: green;'>Your account has been created successfully. You are now signed in.</p>";
}
?>

<?php
//Lets include the footer
include __DIR__ . '/templates/footer.php';
