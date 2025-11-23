<?php
session_start();
include "connection.php";

$email_or_username_err = $password_err = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $email_or_username = trim($_POST["email_or_username"]);
    $password = trim($_POST["password"]);

    if(empty($email_or_username)){
        $email_or_username_err = "Please enter email or username.";
    }

    if(empty($password)){
        $password_err = "Please enter your password.";
    }

    if(empty($email_or_username_err) && empty($password_err)){
        $sql = "SELECT id, username, email, password FROM user WHERE email=? OR username=?";
        if($stmt = $con->prepare($sql)){
            $stmt->bind_param("ss", $email_or_username, $email_or_username);
            $stmt->execute();
            $stmt->store_result();

            if($stmt->num_rows == 1){
                $stmt->bind_result($id, $username, $email, $hashed_password);
                $stmt->fetch();
                if(password_verify($password, $hashed_password)){
                    $_SESSION['id'] = $id;
                    $_SESSION['username'] = $username;
                    header("location: dashboard.php");
                    exit;
                } else {
                    $password_err = "Incorrect password.";
                }
            } else {
                $email_or_username_err = "Account not found.";
            }
            $stmt->close();
        }
    }

    $con->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sign In - Mini Facebook</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <div class="fb-logo">f</div>
    <div class="login-box">
        <h2>Log Into Facebook</h2>
        <form action="" method="post">
            <input type="text" name="email_or_username" placeholder="Email or Username">
            <span style="color:red"><?= $email_or_username_err ?></span>

            <input type="password" name="password" placeholder="Password">
            <span style="color:red"><?= $password_err ?></span>

            <button type="submit" class="login-btn">Log In</button>
        </form>
        <a href="#" class="forgot">Forgotten password?</a>
        <div class="line"></div>
        <button class="create-btn" onclick="window.location.href='signup.php';">Create New Account</button>
    </div>
</div>
</body>
</html>
