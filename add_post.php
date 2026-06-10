<!DOCTYPE html>
<html>
<head>
<title>Add Post</title>

<style>
body{
    font-family:Arial;
    background:#f4f4f4;
}

.container{
    width:500px;
    margin:50px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
}

h2{
    text-align:center;
    color:green;
}

input,textarea{
    width:100%;
    padding:10px;
    margin:10px 0;
}

button{
    width:100%;
    padding:10px;
    background:green;
    color:white;
    border:none;
}
</style>

</head>
<body>

<div class="container">

<h2>Add New Post</h2>

<form action="save_post.php" method="POST">

<input type="text"
name="title"
placeholder="Enter Title"
required>

<textarea
name="content"
rows="5"
placeholder="Enter Content"
required></textarea>

<button type="submit">
Save Post
</button>

</form>

</div>

</body>
</html>