<?php

include(__DIR__ . "/connect.php");

$username=$_SESSION["old_data"]["username"];
$email= $_SESSION["old_data"]["email"];
$password = $_SESSION["old_data"]["password"];

$data=$mysqli_query($conn,"insert into users (username,email,password) values('$username','$email','$password')");

if($data){
    echo("data is inserted");
}else{
    echo("data is not inserted");
}



?>