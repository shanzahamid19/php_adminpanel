<?php
$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS admin_demo");
$conn->select_db("admin_demo");

$conn->query("CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(255)
)");

$conn->query("CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    price DECIMAL(10,2),
    quantity INT,
    image VARCHAR(255)
)");

$check = $conn->query("SELECT * FROM admins WHERE email='admin@example.com'");
if ($check->num_rows == 0) {
    $pass = password_hash("admin123", PASSWORD_DEFAULT);
    $conn->query("INSERT INTO admins (name,email,password)
    VALUES ('Admin','admin@example.com','$pass')");
}

echo "Database Ready!";
?>

