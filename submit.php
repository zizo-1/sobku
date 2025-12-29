<?php
include 'db.php';

$name = $_POST['name'];
$type = $_POST['type'];
$desc = $_POST['description'];
$date = $_POST['date'];

$sql = "INSERT INTO incidents (name,type,description,date,status)
VALUES ('$name','$type','$desc','$date','Pending')";

mysqli_query($conn, $sql);

header("Location: dashboard.php");
?>