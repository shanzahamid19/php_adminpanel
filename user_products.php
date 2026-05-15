<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit;
}
$data = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>

<h2>Products</h2>

<table border="1" cellpadding="10">
<tr>
<th>Name</th>
<th>Price</th>
<th>Quantity</th>
<th>Image</th>
</tr>
<?php foreach ($data as $p): ?>
<tr>
<td><?= $p['name'] ?></td>
<td><?= $p['price'] ?></td>
<td><?= $p['quantity'] ?></td>
<td><img src="uploads/<?= $p['image'] ?>" width="60"></td>
</tr>
<?php endforeach; ?>
</table>
<br>

<a href="user_dashboard.php">Back</a>

