<?php
include "db.php";

$id=$_GET['id'];

$result=$conn->query("SELECT * FROM posts WHERE id=$id");

$row=$result->fetch_assoc();

if(isset($_POST['update'])){

$title=$_POST['title'];
$content=$_POST['content'];

$stmt=$conn->prepare("UPDATE posts SET title=?,content=? WHERE id=?");

$stmt->bind_param("ssi",$title,$content,$id);

$stmt->execute();

header("Location: dashboard.php");
}
?>

<form method="post">

<input type="text" name="title" value="<?php echo $row['title']; ?>">

<textarea name="content"><?php echo $row['content']; ?></textarea>

<input type="submit" name="update" value="Update">

</form>