<?php
include("config.php");

$user = $_POST['username'];
$pass = $_POST['password'];

$query = "SELECT * FROM users WHERE username = '$user' AND password = '$pass'";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    header("Location: dashboard.php");
} else {
    echo "Login incorrecto";
}
?>