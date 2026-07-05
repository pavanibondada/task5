<?php
session_start();
include "db.php";

$message="";

if(isset($_POST['login'])){

$email=trim($_POST['email']);
$password=trim($_POST['password']);

if(empty($email) || empty($password)){
$message="All fields are required";
}
else{

$stmt=$conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s",$email);
$stmt->execute();

$result=$stmt->get_result();

if($result->num_rows>0){

$row=$result->fetch_assoc();

if($password==$row['password']){

$_SESSION['username']=$row['username'];
$_SESSION['role']=$row['role'];

header("Location: dashboard.php");
exit();

}
else{
$message="Invalid Password";
}

}
else{
$message="User Not Found";
}

}
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Login</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="login">

<h2>Login</h2>

<form method="post">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<input type="submit" name="login" value="Login">

</form>

<p><?php echo $message; ?></p>

</div>

</body>

</html>