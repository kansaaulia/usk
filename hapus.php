<?php
include "koneksi.php";
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
$id_todo = $_GET['id_todo'];

$sql = "DELETE FROM todo WHERE id_todo='$id_todo'";
$query = mysqli_query($koneksi, $sql);

if ($query) {
    header("location: index.php?hapus=sukses");
} else {
    header("location: index.php?hapus=gagal");
}
?>
