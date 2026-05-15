<?php
require_once "../config/db.php";
require_once "../includes/header.php";
require_once "../includes/sidebar.php";

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if ($_POST) {
    $img = $product['image'];
    if (!empty($_FILES['image']['name'])) {
        $img = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $img);
    }
    $stmt = $pdo->prepare("UPDATE products
                           SET name=?, price=?, quantity=?, image=?
                           WHERE id=?");
    $stmt->execute([
        $_POST['name'],
        $_POST['price'],
        $_POST['quantity'],
        $img,
        $id
    ]);
    header("Location: list.php");
    exit;
}
?>

<h2>Edit Product</h2>
<form method="POST" enctype="multipart/form-data">
Name:<br>
<input type="text" name="name" value="<?= $product['name'] ?>" required><br><br>
Price:<br>
<input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required><br><br>
Quantity:<br>
<input type="number" name="quantity" value="<?= $product['quantity'] ?>" required><br><br>
Current Image:<br>
<img src="../uploads/<?= $product['image'] ?>" width="80"><br><br>
Change Image:<br>
<input type="file" name="image"><br><br>
<button type="submit">Update</button>
</form>

<?php require_once "../includes/footer.php"; ?>
