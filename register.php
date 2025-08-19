<?php
session_start();
include "db.php";

$message = "";

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if ($password !== $confirm) {
        $message = "Passwords do not match!";
    } else {
        // Check if username exists
        $check = "SELECT * FROM users WHERE username='$username'";
        $result = mysqli_query($conn, $check);

        if (mysqli_num_rows($result) > 0) {
            $message = "Username already taken!";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, password) VALUES ('$username', '$hashedPassword', 'user')";

            if (mysqli_query($conn, $sql)) {
                $_SESSION['username'] = $username;
                header("Location: welcome.php");
                exit();
            } else {
                $message = "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="styles.css/index.css">
</head>
<body>
<div class="login-box">
    <h2>Register</h2>
    <?php if ($message != "") echo "<p class='error'>$message</p>"; ?>
    <form method="POST" action="">
        <div class="input-box">
            <input type="text" name="username" placeholder="Username" required>
        </div>
        <div class="input-box">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <div class="input-box">
            <input type="password" name="confirm" placeholder="Confirm Password" required>
        </div>
        <button type="submit" name="register">Sign Up</button>
    </form>
    <p>Already have an account? <a href="index.php">Login here</a></p>
</div>
</body>
</html>
