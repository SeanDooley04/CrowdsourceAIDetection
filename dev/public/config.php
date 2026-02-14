<?php
$hostname = "localhost";
$con_username = "CSAI";
$con_password = "12345";
$dbname = "csaidb";

// Create connection
$conn = mysqli_connect($hostname, $con_username, $dbname);

// Check connection
if (mysqli_connect_errno()) {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  exit();
}
printf ("connection successful<br>");
?>
