<?php
$host = "127.0.0.1";   // IMPORTANT (use this)
$user = "root";
$password = "#shriya@2605";        // or your password if set
$db = "lost_found_db";

$conn = mysqli_connect($host, $user, $password, $db);

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>