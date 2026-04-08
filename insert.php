<?php
include 'db.php';

if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['course']))
{
$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];

$sql = "INSERT INTO students (name,email,course) VALUES ('$name','$email','$course')";

if(mysqli_query($conn,$sql)){
    echo "Data inserted successfully";
}else{
    echo "Error";
}
}
?>