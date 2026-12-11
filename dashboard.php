<?php 
session_start();
if(!isset($_SESSION['email'])){
    header("Location: login_1.php");
    exit();
}
include 'db_connect.php';


$fullname = $_SESSION['fullname'];
$email = $_SESSION['email'];
$major = $_SESSION['major'];
$level = $_SESSION['level'];



$page_title ="Dashboard Programming Club";
$current_page = "dashboard";
include 'header.php';
?>
    <main>
        <section>
            <h2>Welcome Back Member!,</h2>
            <p>You have successfully logged into your club acoount. Here is your profile summary</p>
            <article>
                <h3>Member Pofile Information :</h3>
                <p><strong>Full Name:</strong> <?php echo htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Email Address:</strong> <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Academic Major:</strong> <?php echo htmlspecialchars($major, ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Academic Level:</strong> <?php echo htmlspecialchars($level, ENT_QUOTES, 'UTF-8'); ?></p>
            </article>
        </section>

        <section>
            <h2>Available Workshops & Course</h2>
            <p>Register in any of the upcoming club activities below: </p>

            <article>
                <h3>1. First HTML Workshop</h3>
                <p>Learn how to build your first web page step by step without comlpexity.</p>

                <form>
                    <input type="hidden" name="workshop_id"  value="1">
                    <input type="submit" value="Enroll in Workshop">
                </form>
            </article>

            <article>
                <h3>2. CSS Styling &amp; Layout Basics</h3>
                <p>Discover how to style HTML elements and organize page layouts cleanl.</p>

                <form>
                    <input type="hidden" name="workshop_id"  value="2">
                    <input type="submit" value="Enroll in Workshop">
                </form>
            </article>
        </section>

        <section>
            <h2>Submit Your Final Project</h2>
            <p>Every student will create their own web page by the end of the course. Submit your project details below:</p>
            <form>
                <p>
                    <label for="project-title">Project Title:</label>
                    <input type="text" name="project-title" id="project-title" required>
                </p>

                <p>
                    <label for="project-link">Project URL / File:</label>
                    <input type="text" name="project-link" id="project-link" required>
                </p>

                <p>
                    <input type="submit" value="Submit Project">
                </p>
            </form>
        </section>
    </main>
<?php include 'footer.php' ?>