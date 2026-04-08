<!DOCTYPE html>
<html>
<head>
<title>Student Form</title>
</head>
<body>

<h2>Student Registration</h2>

<form action="insert.php" method="post">
Name: <input type="text" name="name"><br><br>
Email: <input type="text" name="email"><br><br>
Course: <input type="text" name="course"><br><br>
<input type="submit" value="Submit">
</form>

</body>
</html>
<?php
include 'db.php';

$sql = "SELECT * FROM students";
$result = mysqli_query($conn,$sql);

echo "<h2>Student List</h2>";
echo "<table border='1'>";
echo "<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Course</th>
</tr>";

while($row = mysqli_fetch_assoc($result))
{
echo "<tr>";
echo "<td>".$row['id']."</td>";
echo "<td>".$row['name']."</td>";
echo "<td>".$row['email']."</td>";
echo "<td>".$row['course']."</td>";
echo "</tr>";
}

echo "</table>";
?>