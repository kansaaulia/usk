<?php
include "koneksi.php";

$id = $_GET['id_todo'];

mysqli_query($koneksi,
    "UPDATE todo 
     SET favorit = IF(favorit=1,0,1)
     WHERE id_todo='$id'"
);

header("Location: index.php");
exit;
