<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['email'])) {
    header("Location: dashboard.php");
    exit();
}
$page_title = "Register Programming Club";
$current_page ="register";
include 'header.php';
?>

<main>
    
    <section>
        <h1>New Member Registeration Form</h1>
        <p>Please enter your basic information to contact</p>
        <form action="register.php" method="post" onsubmit="return validateLoginForm()" novalidate>
                <p>
                <label for="Full_Name">Full Name</label>
                <input type="text" id="Full_Name" name="fullname" required>
                </p>

                <p>
                <label for="Email">Email</label>
                <input type="email" id="Email" name="email" placeholder="Example@gmail.com" required>
                </p>

                <p>
                <label for="Phone">Phone</label>
                <input type="tel" id="Phone" name="phone">
                </p>

                <p>
                <label for="Password">Password</label>
                <input type="password" id="Password" name="password" required>
                </p>

                <p>
                    <label for="academic-major"> Academic Major:</label>
                    <select name="major" id="academic-major" name="academicmajor">
                        <option value="IT">Information Tecnology</option>
                        <option value="CS">Computer Science</option>
                        <option value="IS">Information System</option>
                        <option value="Other">Other</option>
                    </select>
                </p>

                <p>
                    <fieldset>
                       <legend>Academic Level:</legend>

                       <input type="radio" name="level" id="lvl1" value="level 1">
                       <label for="lvl1">Level 1</label>

                       <input type="radio" name="level" id="lvl2" value="level 2">
                       <label for="lvl2">Level 2</label>

                       <input type="radio" name="level" id="lvl3" value="level 3">
                       <label for="lvl3">Level 3</label>

                       <input type="radio" name="level" id="lvl4" value="level 4">
                       <label for="lvl4">Level 4</label>

                       <input type="radio" name="level" id="lvl5" value="level 5">
                       <label for="lvl5">Level 5</label>
                    </fieldset>
                </p>

                <p>
                    <p>
                        <input type="submit" value="Submit Data">
                    </p>
                </p>
        </form>
    </section>

</main>

<?php include 'footer.php';?>