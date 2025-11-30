<?php
$host = "localhost";
$user = "u162789088_ymsr12345";
$pass = "Ymsr12345";
$db = "u162789088_ymsr12345";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>