<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST["username"];
    $password = $_POST["password"];
    $res = mysqli_query($conn, "SELECT username, password FROM login WHERE username = '$username' and password = '$password'");

    if(!$res){
        echo "Login Error: " . mysqli_error($conn);
    };
    $user = mysqli_fetch_assoc($res);
    if($user && $user['password'] == $password){
        echo "login succesfull";
    }else{
        echo "Invalid Credentials";
    }
}
?>

<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Registration Form</title>
    <link rel="stylesheet" href="./global.css">
</head>
<body>
    <div>
        <div class="nav-container">
            <nav>
                <li><a href="">Index</a></li>
                <li><a href="/student_registration.html">Student</a></li>
                <li><a href="">Teacher</a></li>
                <li><a href="">Course</a></li>
                <li><a href="">Login</a></li>
            </nav>
        </div>
        <div class="form-container">
            <h3>Login Form</h3>
            <form  action="" method="POST">
                <label for="username">User Name</label>
                <input type="text" id="username" name="username">

                <label for="password">Password</label>
                <input type="text" id="password" name="password"> 


                <div class="btn">
                    <button type="submit">
                        Login
                    </button>
                </div>
            </form>
        </div>
        <footer>
            Fotter Page
        </footer>
    </div>
</body>
</html>