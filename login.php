<?php
session_start();
if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

<h1>Login</h1>

<form action="proses_login.php" method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <br><br>
    <input type="password" name="password" placeholder="Password" required>
    <br><br>
    <button type="submit">Login</button>
</form>

<p>Belum punya akun?
    <a href="register.php">Register</a>
</p>

<?php if (isset($_GET['error'])): ?>
    <p style="color:red;">Username atau password salah</p>
<?php endif; ?>

</body>
</html>
