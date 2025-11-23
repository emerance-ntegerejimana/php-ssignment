<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facebook Login</title>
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

.container {
    text-align: center;
}

.fb-logo {
    color: #1877f2;
    font-size: 60px;
    font-weight: bold;
    margin-bottom: 20px;
}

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

.login-btn {
    width: 100%;
    padding: 14px;
    background: #1877f2;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 17px;
    cursor: pointer;
    margin-top: 10px;
}

.login-btn:hover {
    background: #0f5bd4;
}

.forgot {
    display: block;
    margin-top: 10px;
    color: #1877f2;
    text-decoration: none;
    font-size: 14px;
}

.line {
    height: 1px;
    background: #ddd;
    margin: 20px 0;
}

.create-btn {
    width: 100%;
    padding: 14px;
    background: #42b72a;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 17px;
    cursor: pointer;
}

.create-btn:hover {
    background: #36a420;
}

.page-link {
    font-size: 13px;
    color: #1c1e21;
    margin-top: 15px;
}

    </style>
</head>
<body>

<div class="container">

    <h1 class="fb-logo">facebook</h1>

    <div class="login-box">
        <h2>Log Into Facebook</h2>

        <input type="text" placeholder="Email or Phone">
        <input type="password" placeholder="Password">

        <button class="login-btn">Log In</button>

        <a href="#" class="forgot">Forgotten password?</a>

        <div class="line"></div>

        <button class="create-btn">Create New Account</button>

        <p class="page-link">Create a Page for a celebrity, band or business.</p>
    </div>

</div>

</body>
</html>
