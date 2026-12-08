<?php
include("db_connect.php");

if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $email = mysqli_real_escape_string($conn,trim($_POST['email']));
        $Password =$_POST['password'];

        $query = "Select * from members where email = '$email'";
        $result = mysqli_query($conn,$query);
        if(mysqli_num_rows($result) == 1)
        {
            $member = mysqli_fetch_array($result);
            if(password_verify($Password,$member['password']))
            {
                header("Location:dashboard.html");
                exit();
            }
            else
            {
                echo "
                <script> alert('Your Password Isn\'t Correct');
                window.history.back();
                </script>";
                exit();
            };
        }
        else{
            echo "<script>
                    alert('This Account Dosen\'t Exist');
                    window.history.back();
                    </script>";
                    exit();
        }

        mysqli_close($conn);
    }
    
?>