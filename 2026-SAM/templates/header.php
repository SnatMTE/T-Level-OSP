<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title . " - " . $site_name; ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<a href="#main" class="skip-link">Skip to main content</a>
<header class="site-header">
    <a class="brand" href="/index.php" aria-label="ToKa home">ToKa</a>

    <nav class="primary-nav" aria-label="Main navigation">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="content.php">Content</a></li>
            <li><a href="plans.php">Plans</a></li>
            <li><a href="book.php">Book</a></li>
            <li><a href="community.php">Community</a></li>
        </ul>
    </nav>

    <nav class="account-nav" aria-label="Account navigation">
        <a href="search.php">Search</a>
        <?php
if (is_logged_in()) {
    echo '<a href="account.php">Account</a>';
    echo '<a href="sign-out.php">Sign Out</a>';
    if (is_admin()) {
        echo '<a href="admin/index.php">Admin</a>';
    }
} else {
    echo '<a href="sign-in.php">Sign In</a>';
    echo '<a class="join-button" href="join.php">Join Free</a>';
}
?>

    </nav>
</header>

<main id="main">
    <h2><?php echo $page_title; ?></h2>

