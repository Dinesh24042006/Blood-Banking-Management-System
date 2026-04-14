<?php
session_start();
include_once"db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);

    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION["username"] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Invalid Username or Password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | Blood Bank</title>

<style>
body{
    margin:0;
    padding:0;
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(#e0e0e0);
    font-family: Arial, sans-serif;
}

.login-box{
    width:350px;
    background:#fff;
    padding:30px;
    border-radius:10px;
    box-shadow:0 15px 40px rgba(126, 7, 206, 0.3);
}

.login-box h2{
    text-align:center;
    color:#c40000;
    margin-bottom:25px;
}

.form-group{
    margin-bottom:15px;
}

.form-group input{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
    outline:none;
}

.form-group input:focus{
    border-color:#c40000;
}

.login-btn{
    width:100%;
    padding:12px;
    background:#c40000;
    color:white;
    border:none;
    border-radius:5px;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

.login-btn:hover{
    background:#a00000;
}

.error{
    margin-top:10px;
    text-align:center;
    color:red;
    font-size:14px;
}
input, button {
    width: 100%;
    height: 45px;
    padding: 10px;
    margin-top: 12px;
    border-radius: 8px;
    font-size: 16px;
    box-sizing: border-box;
}

button {
    background-color: #b22222;
    color: white;
    border: none;
    cursor: pointer;
}

button:hover {
    opacity: 0.9;
}
</style>
</head>

<body>

<div class="login-box">
    <h2>Blood Bank Login</h2>

    <form method="POST">
        <div class="form-group">
            <input type="text" name="username" placeholder="Enter Username" required>
        </div>

        <div class="form-group">
            <input type="password" name="password" placeholder="Enter Password" required>
        </div>

        <button type="submit" class="login-btn">Login</button>
    </form>

    <?php if($message!=""){ ?>
        <div class="error"><?php echo $message; ?></div>
    <?php } ?>
</div>

</body>
</html>