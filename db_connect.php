<?php
$host = "localhost";
$user = "labuser"; 
$pass = "StrongP@ssw0rd!";
$db = "student_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
