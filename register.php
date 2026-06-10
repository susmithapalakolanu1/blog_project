<?php
include 'db.php';

if(isset($_POST['register']))
{
    $username = $_POST['username'];

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    mysqli_query(
        $conn,
        "INSERT INTO users(username,password)
        VALUES('$username','$password')"
    );

    $msg = "Registration Successful";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<style>
body{
    font-family: Arial;
    background:#f0f2f5;
}

.container{
    width:350px;
    margin:100px auto;
    padding:20px;
    background:white;
    border-radius:10px;
    box-shadow:0 0 10px gray;
}

h2{
    text-align:center;
    color:blue;
}

input{
    width:100%;
    padding:10px;
    margin:8px 0;
}

button{
    width:100%;
    padding:10px;
    background:green;
    color:white;
    border:none;
    cursor:pointer;
}

.success{
    color:green;
    text-align:center;
    font-weight:bold;
}
</style>

</head>

<body>

<div class="container">

<h2>User Registration</h2>

<?php
if(isset($msg))
{
    echo "<p class='success'>$msg</p>";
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
name="register">
Register
</button>

</form>

</div>

</body>
</html>