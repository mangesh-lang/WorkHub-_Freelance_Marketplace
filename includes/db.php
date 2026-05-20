<?php
$conn = mysqli_connect("localhost", "root", "", "workhub");

if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}
?>