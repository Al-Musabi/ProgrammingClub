<?php
include 'db_connect.php';

if($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        $fullName=mysqli_real_escape_string($conn,trim($_POST['fullname']));
        $email =mysqli_real_escape_string($conn,trim($_POST['email']));
        $phone =mysqli_real_escape_string($conn,trim($_POST['phone']));
        $password =mysqli_real_escape_string($conn,trim($_POST['password']));
        $password =$_POST['password'];
        $academic_major = mysqli_real_escape_string($conn,trim($_POST['major']));
        $academic_level = mysqli_real_escape_string($conn,trim($_POST['level']));
        $check_sql ="select memberID from members where email = '$email'";
        $check_result = mysqli_query($conn,$check_sql);

        if(mysqli_num_rows($check_result) > 0)
            {
                echo " 
                <script>
                    alert('this email already exist');
                    window.history.back();
                </script>";
                exit();
            }

            $hash_password = password_hash($password,PASSWORD_DEFAULT);

            $Sql_1 ="insert into members(fullname,email,password,phone,academic_major,academic_level) 
            values('$fullName','$email','$hash_password','$phone','$academic_major','$academic_level')";

            if(mysqli_query($conn,$Sql_1))
                {
                    echo "<script> alert('Insert New Member done sucessfully');
                    window.location.href='login.html';
                    </script>";
                }else{
                    echo "<script> alert('There is Wrong');
                    window.location.href('register.html');
                    </script>";
                }
            mysqli_close($conn);
    }
?>
