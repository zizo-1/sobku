<?php
include 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];

$result = mysqli_query($conn,
"SELECT * FROM admin WHERE email='$email' AND password='$password'");

if (mysqli_num_rows($result) > 0) {
  header("Location: dashboard.php");
} else {
  echo "Login Failed";
}
?>