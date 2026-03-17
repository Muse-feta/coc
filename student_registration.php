<?php
include "db.php";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST["name"];
    $id = $_POST["id"];
    $age = $_POST["age"];
    $sex = $_POST["sex"];
    $year = $_POST["year"];

    $res = mysqli_query($conn, "INSERT INTO students (Id, Name, Age, Sex, Year) VALUES ('$id','$name','$age','$sex','$year')");

    if($res){
        echo "student created succsfully";
    }else{
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Regstration Form</title>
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
            <h3>Student Registration Form</h6>
            <form  action="" method="post">
                <label for="name">Name</label>
                <input type="text" id="name" name="name">

                <label for="id">Id</label>
                <input type="text" id="id" name="id"> 

                <label for="age">Age</label>
                <input type="text" id="age" name="age">

                <label for="sex">Sex</label>
                <input type="text" id="sex" name="sex"> 

                <label for="year">Year</label>
                <input type="text" id="year" name="year">

                <div class="btn">
                    <button type="submit">
                        Register
                    </button>
                    <button type="submit">
                        Update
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