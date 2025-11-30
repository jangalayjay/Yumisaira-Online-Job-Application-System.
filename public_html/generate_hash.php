<?php
// Replace 'admin123' with your desired password
$password = "ymsr2022!"; 
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
echo "Hashed password: " . $hashedPassword;
?>
