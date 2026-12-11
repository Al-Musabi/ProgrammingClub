<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_logged_in = isset($_SESSION['email']);
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title><?php echo $page_title;?></title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <header>
            <h1>Beginer Programming Club</h1>
            <nav class="reg">
                <?php if ($current_page != "index") { ?>
                <a href="index.php">Home</a>
                <?php } ?>
                <?php if ($is_logged_in) { ?>
                    <?php if ($current_page != "dashboard") { ?>
                    <a href="dashboard.php">Dashboard</a>
                    <?php } ?>
                    <a href="logout.php">Log out</a>
                <?php } else { ?>
                    <?php if ($current_page == "login" || $current_page == "index") { ?>
                    <a href="register_1.php">Create New Account</a>
                    <?php } ?>
                    <?php if ($current_page == "register" || $current_page == "index") { ?>
                    <a href="login_1.php">Login</a>
                    <?php } ?>
                <?php } ?>
            </nav>
        </header>