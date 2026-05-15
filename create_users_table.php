<?php
$conn = new mysqli("localhost", "root", "", "admin_demo");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(255)
)");

$check = $conn->query("SELECT * FROM users WHERE email='user@example.com'");
if ($check->num_rows == 0) {
    $pass = password_hash("user123", PASSWORD_DEFAULT);

    $conn->query("INSERT INTO users (name,email,password)
    VALUES ('User','user@example.com','$pass')");
}
echo "Users table ready!";
?>

