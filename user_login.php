<?php
session_start();
require_once "config/db.php";
$error = "";

if ($_POST) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$_POST['email']]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'], $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        header("Location: user_dashboard.php");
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
<h2>User Login</h2>

<?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
<input name="email" placeholder="Email" required><br><br>
<input type="password" name="password" required><br><br>
<button>Login</button>
</form>
</div>
</body>
</html>

