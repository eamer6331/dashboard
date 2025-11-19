<?php
session_start();
include("../validation.php");

$username=$_POST["username"];
$email=$_POST["email"];
$password=$_POST["password"];
$confirmpassword=$_POST["confirmpassword"];

$error=[];

if(isempty($username)){
    $error["username"] = "username is empty";
} elseif (min_string($username, 3)) {
    $error["username"] = "username is less than 3";
}elseif(max_string($username,20)){
    $error["username"] = "username is more than 20";
}

if (isempty($email)) {
    $error["email"] = "email is empty";
} elseif(emailvalidate($email)){
    $error["email"]="there is not email format";
}

if (isempty($password)) {
    $error["password"] = "password is empty";
} elseif (min_string($password, 6)) {
    $error["password"] = "password is less than 6";
} elseif (max_string($password, 20)) {
    $error["password"] = "password is more than 20";
}

if (isempty($confirmpassword)) {
    $error["confirmpassword"] = "confirm password is empty";
} elseif(confirmpassword($confirmpassword,$password)){
    $error["confirmpassword"] = "confirm password is not same to password";

}

    
if(!empty($error)){
    $_SESSION["registererror"]=$error;
    $_SESSION["old_data"]=$_POST;
    header("location:register.php");
} else{
    unset($_SESSION["registererror"]);

    header("location:../profile.php");
}   






?>