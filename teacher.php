<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $action = $_POST["action"];
    $tid = $_POST["tid"];
    $tname = $_POST["tname"];
    $major = $_POST["major"];
if($action == "search"){
        $query = $_POST["search"];

    $serch_res = mysqli_query($conn, "SELECT T_ID, T_Name, Major FROM `teachers` where T_ID = '$query' limit 1");

    $search = mysqli_fetch_assoc($serch_res);

    if($search){
        echo "Result:- " . $search['T_Name'];
    }else{
        echo "not Found";
    };
};

if($action == "register"){
        $res =  mysqli_query($conn, "INSERT INTO teachers (T_ID, T_Name, Major) VALUES ('$tid', '$tname', '$major')");
    if($res){
        echo "teacher info created succesfully";
    }else{
        echo "Error: " . mysqli_error($conn);
    }
}

if($action == "update" ){
    $res = mysqli_query($conn, "UPDATE teachers SET T_ID='$tid', T_Name='$tname', Major='$major' WHERE T_ID='$tid'");
    if($res){
        echo "teacher info updated succesfully";
    }else{
        echo "Error: " . mysqli_error($conn);
    }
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
            <h3>Teacher Registration Form</h3>
            <form  action="" method="POST">
                <label for="tid">T_Id</label>
                <input type="text" id="tid" name="tid">

                <label for="tname">T_Name</label>
                <input type="text" id="tname" name="tname"> 

                <label for="major">Major</label>
                <input type="text" id="major" name="major">

                <label for="search">Search</label>
                <input type="text" id="search" name="search">


                <div class="btn">
                    <button type="submit" name="action" value="register">
                        Register
                    </button>
                    <button type="submit" name="action" value="update">
                        Update
                    </button>
                    <button type="submit" name="action" value="search">
                        Search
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