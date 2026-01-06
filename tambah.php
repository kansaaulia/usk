<?php
include "koneksi.php";
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
$sql = "SELECT * FROM category";
$query = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1>Tambah</h1>

    <form action="proses_tambah.php" method="post">

        <label>Title</label>
        <input type="text" name="title" id="title"><br><br>

        <label>Description</label><br>
        <textarea name="description" id="description"></textarea><br><br>

        <label>Category</label>
        <select name="id_category" id="">
            <?php while ($kategori = mysqli_fetch_assoc($query)): ?>
                <option value="<?= $kategori['id_category']; ?>">
                    <?= $kategori['category']; ?>
                </option>
            <?php endwhile; ?>
        </select><br><br>

        <label>Status</label><br>
        <select name="status" id="">
            <option value="pending">Pending</option>
            <option value="done">Done</option>
        </select><br><br>

      
        <button type="submit">Tambah Data</button>

    </form>

</body>
</html>
