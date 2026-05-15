<?php
require_once "../config/db.php";
require_once "../includes/header.php";
require_once "../includes/sidebar.php";

$data = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>

<h2>Products List</h2>
<a href="add.php" style="padding:8px;background:green;color:white;text-decoration:none;">Add Product</a>
<br><br>
<table border="1" cellpadding="10" cellspacing="0">
<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Qty</th>
<th>Image</th>
<th>Action</th>
</tr>

<?php foreach ($data as $p): ?>
<tr>
<td><?= $p['id'] ?></td>
<td><?= $p['name'] ?></td>
<td><?= $p['price'] ?></td>
<td><?= $p['quantity'] ?></td>
<td><img src="../uploads/<?= $p['image'] ?>" width="60"></td>
<td>
<a href="edit.php?id=<?= $p['id'] ?>">Edit</a> |
<a href="delete.php?id=<?= $p['id'] ?>" onclick="return confirm('Delete this product?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>

</table>

<?php require_once "../includes/footer.php"; ?>

