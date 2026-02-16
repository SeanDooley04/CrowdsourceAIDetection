<?php
require_once 'config.php';

$message = "";
$toastClass = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $hash = '';
    // Prepare and execute
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
    // Loop through each row of data
    while($row = $result->fetch_assoc()) {
        // Assign data to PHP variables
        $hash = $row["password"];
    }
    } else {
        echo "0 results";
    }
    

    if ($result->num_rows > 0) {

        if (password_verify($password, $hash)) {
            $message = "Login successful";
            $toastClass = "bg-success";
            // Start the session and redirect to the dashboard or home page
            session_start();
            $_SESSION['email'] = $email;
            header("Location: index.php");
            exit();
        } else {
            $message = "Incorrect password";
            $toastClass = "bg-danger";
        }
    } else {
        $message = "Email not found";
        $toastClass = "bg-warning";
    }

    $stmt->close();
    $conn->close();
}

//include("login.html");
echo $hash;
echo $password;


?>
