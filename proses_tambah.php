<?php
include 'koneksi.php';

$title = $_POST['title'];
$description = $_POST['description'];
$status = $_POST['status'];
$id_category = $_POST['id_category'];

$sql = "INSERT INTO todo (title, description, status, id_category)
        VALUES ('$title', '$description', '$status','$id_category')";  
$query = mysqli_query($koneksi,$sql);

if($query){
    header("location:index.php?tambah=sukses");
}else{
    header("location:index.php?tambah=gagal");
}
?> 