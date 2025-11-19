<?php
$localhost = "localhost";
$dbname    = "ecommerce";
$dbusername = "root";
$dbpassword = "";

$conn = mysqli_connect($localhost, $dbusername, $dbpassword, $dbname);

if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}
