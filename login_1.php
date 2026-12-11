<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['email'])) {
    header("Location: dashboard.php");
    exit();
}
$page_title ="Login Programming Club";
$current_page = "login";
include 'header.php';
?>

<main>
    
    <section>
        <form action="login.php" method="POST" onsubmit="return validateLoginForm()">
        
            <p>
                <h2>Member Login</h2>
            </p>

            <p>Please enter your credentials to access your account:</p>
            <p>
                <label for="email">Email Address:</label>
                <input type="email" name="email" id="email"><br>
                <span id="emailError" style="color:rgb(255, 0, 0);"></span>
            </p>

            <p>
                <label for="password">Password:</label>
                <input type="password" name="password" id="password"><br>
                <span id="passwordError" style="color:rgb(255, 0, 0);"></span>

            </p>

            <p>
                <input type="submit" value="Login">
            </p>

        </form>
    </section>
    
</main>
    <script src="script.js"></script>
<?php include 'footer.php';?>