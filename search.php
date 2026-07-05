<?php

include "db.php";

$search=$_GET['search'];

$stmt=$conn->prepare("SELECT * FROM posts WHERE title LIKE ?");

$value="%".$search."%";

$stmt->bind_param("s",$value);

$stmt->execute();

$result=$stmt->get_result();

?>

<h2>Search Results</h2>

<table border="1">

<tr>

<th>ID</th>

<th>Title</th>

<th>Content</th>

</tr>

<?php

while($row=$result->fetch_assoc()){

echo "<tr>";

echo "<td>".$row['id']."</td>";

echo "<td>".$row['title']."</td>";

echo "<td>".$row['content']."</td>";

echo "</tr>";

}

?>

</table>

<br>

<a href="dashboard.php">Back</a>