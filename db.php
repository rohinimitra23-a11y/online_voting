<?php
$conn = mysqli_connect("localhost", "root", "", "voting_db");
if(!$conn){
    die("Failed to connect: " . mysqli_connect_error());
}
?>
