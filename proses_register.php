<?php
include "koneksi.php";

$name     = $_POST['nama'];
$email    = $_POST['email'];
$username = $_POST['username'];
$password = $_POST['password'];
$birth    = $_POST['tanggal_lahir'];

// cek username / email
$cek = mysqli_query(
    $koneksi,
    "SELECT * FROM user WHERE username='$username' OR email='$email'"
);

if (mysqli_num_rows($cek) > 0) {
    header("Location: register.php?error=1");
    exit;
}

// hash password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// INSERT SESUAI NAMA KOLOM DB
$sql = "INSERT INTO user 
        (username, password, name, email, birth)
        VALUES
        ('$username', '$password_hash', '$name', '$email', '$birth')";

mysqli_query($koneksi, $sql);

header("Location: login.php");
exit;
