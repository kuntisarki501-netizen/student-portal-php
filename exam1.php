<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "exam_db";
   

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Could not connect! Error: " . mysqli_connect_error());
}

