<?php
include 'db.php';

$id = $_GET['id'];

mysqli_query($conn,
"UPDATE incidents SET status='Resolved' WHERE id=$id");

header("Location: dashboard.php");
?>