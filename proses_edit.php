<?php
include 'koneksi.php';

$id_todo= $_GET['id_todo'];
$title = $_GET['title'];
$description = $_GET['description'];
$id_category = $_GET['id_category'];
$status = $_GET['status'];

$sql = "UPDATE todo SET
        title='$title', description='$description', 
        id_Category='$id_category', 
        status='$status' WHERE id_todo='$id_todo'";
$query = mysqli_query($koneksi, $sql);

if($query){
    header("location:index.php?edit=sukses");
}else{
    header("location:index.php?edit=gagal");
}

?>
