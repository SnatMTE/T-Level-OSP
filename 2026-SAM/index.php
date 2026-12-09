<?php
//General includes
include __DIR__ . '/config.php';


$page_title = "Home";

//Lets include the header
include __DIR__ . '/templates/header.php';
?>

<?php if (isset($_GET['signout']) && $_GET['signout'] === 'success') {
    echo "<p style='color: green;'>You have successfully signed out.</p>";
}
    if (isset($_GET['success']) && $_GET['success'] === 'account_created') {
    echo "<p style='color: green;'>Your account has been created successfully. You are now signed in.</p>";
    }   

    if (isset($_GET['error']) && $_GET['error'] === 'access_denied') {
    echo "<p style='color: red;'>Access denied. You do not have permission to
    access this page.</p>";
        }
?>

<?php
//Lets include the footer
include __DIR__ . '/templates/footer.php';