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
    <title>Register</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

<h1>Register</h1>

<form action="proses_register.php" method="POST">
    <input type="text" name="nama" placeholder="Nama Lengkap" required>
    <br><br>

    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <input type="text" name="username" placeholder="Username" required>
    <br><br>

    <input type="password" name="password" placeholder="Password" required>
    <br><br>

    <input type="date" name="tanggal_lahir" required>
    <br><br>

    <button type="submit">Register</button>
</form>

<p>Sudah punya akun?
    <a href="login.php">Login</a>
</p>

<?php if (isset($_GET['error'])): ?>
    <p style="color:red;">Username atau email sudah digunakan</p>
<?php endif; ?>

</body>
</html>
