<?php
$hostname = "localhost";
$con_username = "csai";
$con_password = "12345";
$dbname = "user_registration";

// Create connection
$conn = mysqli_connect($hostname, $con_username, $con_password, $dbname);

// Check connection
if (mysqli_connect_errno()) {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  exit();
}
//printf ("connection successful<br>");
?>
