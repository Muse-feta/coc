<?php
$conn = mysqli_connect("localhost", "root", "", "coc");
if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}else{
    echo "Connection Successfull";
}
?>