<?php
require_once "config/db.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";

$total = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
?>

<h2>Dashboard</h2>

<p>Welcome <?php echo $_SESSION['admin_name']; ?></p>

<h3>Total Products: <?php echo $total; ?></h3>

<?php require_once "includes/footer.php"; ?>


