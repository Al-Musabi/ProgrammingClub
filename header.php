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
                <?php if($current_page != "index" && $current_page != "dashboard"){?>
                <a href="index.php">Home</a>
                <?php }?>
                <?php if($current_page =="login" || $current_page =="index"){?>
                <a href="register_1.php">Create New Account</a>
                <?php }?>
                <?php if($current_page =="register" || $current_page =="index"){?>
                <a href="login_1.php">Login</a>
                <?php }?>
                <?php if($current_page == "dashboard"){?>
                <a href="login_1.php">Log out</a>
                <?php }?>
            </nav>
        </header>