<?php
$server = "localhost";
$username = "root";
$password = "";
$dbname = "pharmacy_system";

$con = mysqli_connect($server, $username, $password, $dbname);

if (!$con) {
die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($con, 'utf8mb4');
?>