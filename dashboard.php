<?php
session_start();
include "db.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM posts ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Welcome <?php echo $_SESSION['username']; ?></h2>

<p>Role: <?php echo $_SESSION['role']; ?></p>

<a href="add_post.php">Add Post</a>

<form action="search.php" method="GET">
<input type="text" name="search" placeholder="Search Title">
<input type="submit" value="Search">
</form>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Title</th>
<th>Content</th>
<th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['content']; ?></td>

<td>

<a href="edit_post.php?id=<?php echo $row['id']; ?>">Edit</a>

<a href="delete_post.php?id=<?php echo $row['id']; ?>">Delete</a>

</td>

</tr>

<?php } ?>

</table>

<br>

<a href="logout.php">Logout</a>

</body>
</html>