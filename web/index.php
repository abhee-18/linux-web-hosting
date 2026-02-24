<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
$conn = new mysqli("localhost","webuser","Webb@1234","testdb");

if($conn->connect_error) {
        die("Database connection failed: " .$conn->connect_error);
}
echo"web server +Databse Connected Successfully";
?>




