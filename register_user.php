<?php
include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];

mysqli_query($conn, "INSERT INTO users(username,password) VALUES('$username','$password')");
echo "Registration Successful <a href='index.html'>Login</a>";
?>
