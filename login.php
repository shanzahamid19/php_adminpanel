<?php
session_start();
require_once "config/db.php";
$error = "";

if ($_POST) {
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email=?");
    $stmt->execute([$_POST['email']]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($_POST['password'], $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<body style="background:#f0f2f5;">
<div style="width:300px;margin:100px auto;padding:20px;background:white;">
<h2>Admin Login</h2>

<?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
<input name="email" placeholder="Email"><br><br>
<input type="password" name="password"><br><br>
<button>Login</button>
<br><br>
<a href="user_login.php">Login as user </a>
</form>
</div>
</body>
</html>


