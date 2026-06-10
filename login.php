<?php

session_start();
include 'db.php';

if(isset($_POST['login']))
{
    $username=$_POST['username'];
    $password=$_POST['password'];

    $result=mysqli_query(
        $conn,
        "SELECT * FROM users
        WHERE username='$username'"
    );

    $row=mysqli_fetch_assoc($result);

    if($row &&
       password_verify(
       $password,
       $row['password']))
    {
        $_SESSION['user']=$username;
        $msg="Login Successful";
    }
    else
    {
        $msg="Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>

body{
    font-family:Arial;
    background:#e8f5e9;
}

.container{
    width:350px;
    margin:100px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
}

h2{
    text-align:center;
    color:#0066cc;
}

input{
    width:100%;
    padding:10px;
    margin:8px 0;
}

button{
    width:100%;
    padding:10px;
    background:#0066cc;
    color:white;
    border:none;
    cursor:pointer;
}

.message{
    text-align:center;
    font-weight:bold;
    color:red;
}
</style>

</head>

<body>

<div class="container">

<h2>User Login</h2>

<?php
if(isset($msg))
{
    echo "<p class='message'>$msg</p>";
}
?>

<form method="POST">

<input
type="text"
name="username"
placeholder="Enter Username"
required>

<input
type="password"
name="password"
placeholder="Enter Password"
required>

<button
type="submit"
name="login">
Login
</button>

</form>

</div>

</body>
</html>