<?php
require_once "../config/db.php";

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT image FROM products WHERE id=?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if ($product && $product['image']) {
    $path = "../uploads/" . $product['image'];

    if (file_exists($path)) {
        unlink($path);
    }
}

$stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
$stmt->execute([$id]);

header("Location: list.php");
exit;
?>

