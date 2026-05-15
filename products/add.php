<?php
require_once "../config/db.php";
require_once "../includes/header.php";
require_once "../includes/sidebar.php";

if ($_POST) {
    $img = "";
    if (!empty($_FILES['image']['name'])) {
        $img = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $img);
    }
    $stmt = $pdo->prepare("INSERT INTO products(name, price, quantity, image)
                           VALUES (?, ?, ?, ?)");
    $stmt->execute([
        $_POST['name'],
        $_POST['price'],
        $_POST['quantity'],
        $img
    ]);
    header("Location: list.php");
    exit;
}
?>

<h2>Add Product</h2>
<form method="POST" enctype="multipart/form-data">
Name:<br>
<input type="text" name="name" required><br><br>
Price:<br>
<input type="number" step="0.01" name="price" required><br><br>
Quantity:<br>
<input type="number" name="quantity" required><br><br>
Image:<br>
<input type="file" name="image"><br><br>
<button type="submit">Save</button>
</form>

<?php require_once "../includes/footer.php"; ?>

