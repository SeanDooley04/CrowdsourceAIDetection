<?php
session_start();

if (isset($_SESSION['email'])) {
    include("config.php");
    $email = $_SESSION['email'];
    $sql = "SELECT username FROM users WHERE email='$email'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
    // Loop through each row of data
    while($row = $result->fetch_assoc()) {
        // Assign data to PHP variables
        $username = $row["username"];
        echo "Welcome back, '$username'<br>";
    }
    } else {
    echo "0 results";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Auth Forms</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Fraunces:opsz,wght@9..144,600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .auth-title { font-family: 'Fraunces', serif; }
        .auth-shell {
            min-height: 100vh;
            background: 
                radial-gradient(1200px 600px at 15% 10%, rgba(99, 102, 241, 0.15), transparent 60%),
                radial-gradient(1000px 520px at 85% 20%, rgba(20, 184, 166, 0.12), transparent 55%),
                linear-gradient(180deg, #f8fafc, #f8fafc);
        }
    </style>
</head>
<body class="auth-shell flex items-start justify-center px-4">
    <div class="w-full max-w-md">
        <div class="mb-8 text-center">
            <h1 class="auth-title mt-2 text-4xl font-semibold text-gray-900">Crowdsource AI</h1>
			<p class="text-xs font-medium tracking-wide text-gray-500 uppercase">Detecting AI content through user voting and feedback</p>
        </div>

        <div class="bg-white/80 backdrop-blur-xl border border-gray-200 rounded-3xl p-8 shadow-2xl shadow-indigo-500/10">
            <div class="text-center text-sm text-gray-600 pt-2">
                <?php
                if (!isset($_SESSION['email'])) {
                    echo "<a href='login.html' class='font-bold text-gray-900 underline decoration-indigo-500 underline-offset-4 hover:text-indigo-600'>Log In</a>  ";
					echo "<a href='register.html' class='font-bold text-gray-900 underline decoration-indigo-500 underline-offset-4 hover:text-indigo-600'>Sign Up</a>  ";
                }else{
                    echo "<a href='logout.php' class='font-bold text-gray-900 underline decoration-indigo-500 underline-offset-4 hover:text-indigo-600'>Log out</a>";
                }
                ?>
                </div>
        </div>
    </div>
</body>
</html>