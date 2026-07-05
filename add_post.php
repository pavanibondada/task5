<?php
include "db.php";

if(isset($_POST['save'])){

$title=$_POST['title'];
$content=$_POST['content'];

$stmt=$conn->prepare("INSERT INTO posts(title,content) VALUES(?,?)");

$stmt->bind_param("ss",$title,$content);

$stmt->execute();

header("Location: dashboard.php");
}
?>

<!DOCTYPE html>

<html>

<head>

<title>Add Post</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<h2>Add Post</h2>

<form method="post">

<input type="text" name="title" placeholder="Title" required>

<textarea name="content" required></textarea>

<br><br>

<input type="submit" name="save" value="Save">

</form>

</body>

</html>