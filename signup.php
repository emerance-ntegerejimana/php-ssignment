<?php
session_start();
include "connection.php";

$username = $email = $password = $confirm_password = "";
$username_err = $email_err = $password_err = $confirm_password_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(empty(trim($_POST["username"]))){
        $username_err = "Please enter a username.";
    } else {
        $username = trim($_POST["username"]);
    }
    if(empty(trim($_POST["email"]))){
        $email_err = "Please enter an email.";
    } elseif(!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)){
        $email_err = "Invalid email format.";
    } else {
        $email = trim($_POST["email"]);
    }
    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter a password.";
    } elseif(strlen(trim($_POST["password"])) < 6){
        $password_err = "Password must have at least 6 characters.";
    } else {
        $password = trim($_POST["password"]);
    }

    if(empty(trim($_POST["confirm_password"]))){
        $confirm_password_err = "Please confirm your password.";
    } elseif($password != trim($_POST["confirm_password"])){
        $confirm_password_err = "Passwords do not match.";
    }
    if(empty($username_err) && empty($email_err) && empty($password_err) && empty($confirm_password_err)){
        $sql = "INSERT INTO user (username, email, password) VALUES (?, ?, ?)";
        if($stmt = $con->prepare($sql)){
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt->bind_param("sss", $username, $email, $hashed_password);
            if($stmt->execute()){
                header("location: signin.php"); 
                exit;
            } else {
                echo "Something went wrong. Please try again.";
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
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up - Mini Facebook</title>
<style>
    body {
        background: #f0f2f5;
        font-family: Arial, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .container { text-align: center; }
    .fb-logo { color: #1877f2; font-size: 60px; font-weight: bold; margin-bottom: 20px; }
    .login-box {
        background: white;
        padding: 30px;
        width: 350px;
        margin: auto;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .login-box input {
        width: 100%;
        padding: 14px;
        margin: 10px 0;
        border: 1px solid #dddfe2;
        border-radius: 6px;
        font-size: 15px;
    }
    .create-btn {
        width: 100%;
        padding: 14px;
        background: #42ed20ff;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 17px;
        cursor: pointer;
        margin-top: 10px;
    }
    .create-btn:hover { background: #34d913ff; }
    .line { height: 1px; background: #ddd; margin: 20px 0; }
    .error { color: red; font-size: 13px; text-align: left; }
    .forgot { display: block; margin-top: 10px; color: #1877f2; text-decoration: none; font-size: 14px; }
</style>
</head>
<body>

<div class="container">
    <h1 class="fb-logo">f</h1>
    <div class="login-box">
        <h2>Create Account</h2>
        <form action="" method="post">
            <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars($username) ?>">
            <div class="error"><?= $username_err ?></div>

            <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($email) ?>">
            <div class="error"><?= $email_err ?></div>

            <input type="password" name="password" placeholder="Password">
            <div class="error"><?= $password_err ?></div>

            <input type="password" name="confirm_password" placeholder="Confirm Password">
            <div class="error"><?= $confirm_password_err ?></div>

            <button type="submit" class="create-btn">Sign Up</button>
        </form>

        <div class="line"></div>
        <a href="signin.php" class="forgot">Already have an account? Sign In</a>
    </div>
</div>

</body>
</html>
