<?php
include "koneksi.php";
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
$id_todo = $_GET['id_todo'];
$sql = "SELECT * FROM todo WHERE id_todo='$id_todo'";
$query = mysqli_query($koneksi,$sql);

while($todo=mysqli_fetch_assoc($query)):

$sql2 = "SELECT * FROM category";
$query2 = mysqli_query($koneksi,$sql2);

$status_list = ['pending','done'];


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Edit</h1>
    <form action="proses_edit.php" method="get">
        <input type="hidden" name="id_todo" value="<?= $todo['id_todo'];?>">

        <label for="">Title</label>
        <input type="text" name="title" id="title" value="<?= $todo['title'];?>"><br><br>

        <label for="">Description</label>
        <input type="text" name="description" id="description" value="<?= $todo['description'];?>">
        <br><br>

        <label for="">Category</label>
        <select name="id_category" id="id_category">
            <?php while($category=mysqli_fetch_assoc($query2)) :?>
            <option value="<?= $category['id_category'];?>"
            <?= ($category['id_category']== $todo['id_category'])
            ? 'selected':'';?>>
            <?= $category['category'];?></option>
                <?php endwhile; ?>
        </select>
    
    <label for="">Status</label>
    <select name="status" id="status">
        <?php foreach($status_list as $status): ?>
        <option value="<?= $status ?>"<?= ($todo ['status']== $status)? 
        'selected' : '' ?>><?= $status?></option>
        <?php endforeach; ?>
    </select>

    <input type="submit" value="update">
    </form>
</body>
</html>

<?php endwhile; ?>