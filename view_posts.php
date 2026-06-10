<?php

include 'db.php';

$result = mysqli_query(
    $conn,
    "SELECT * FROM posts"
);

?>

<!DOCTYPE html>
<html>
<head>
<title>View Posts</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
}

.container{
    width:800px;
    margin:30px auto;
}

.post{
    background:white;
    padding:15px;
    margin-bottom:15px;
    border-radius:10px;
    box-shadow:0 0 5px gray;
}

h1{
    text-align:center;
    color:blue;
}

h3{
    color:green;
}

</style>

</head>

<body>

<div class="container">

<h1>All Blog Posts</h1>

<?php

while($row = mysqli_fetch_assoc($result))
{
?>

<div class="post">

<h3>
<?php echo $row['title']; ?>
</h3>

<p>
<?php echo $row['content']; ?>
</p>

<small>
<?php echo $row['created_at']; ?>
</small>

</div>

<?php
}
?>

</div>

</body>
</html>