<?php
$conn = new mysqli("db", "root", "root", "ctf");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>