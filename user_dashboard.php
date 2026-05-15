<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>User Dashboard</h2>
<p>Welcome <?php echo $_SESSION['user_name']; ?></p>
<p>You have limited access (View Only)</p>

<a href="user_products.php">View Products</a><br><br>
<a href="logout.php">Logout</a>

</body>
</html>


