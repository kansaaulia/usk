<?php
include 'koneksi.php';
$filter_category = $_GET['category'] ?? '';

$sql= "SELECT todo.id_todo, todo.title, todo.description, todo.status
        category.category from todo
        JOIN category ON todo.id_category = category.id_catgeory";
 if($filter_category){
    $sql .="WHERE todo.id_category = '$filter_category'";
 }       

$query = mysqli_query($koneksi,$sql);
$sql2 = "SELECT * FROM category";
$query2= mysqli_query($koneksi,$sql2);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TODOLIST</title>
</head>
<body>
    <h1>TODOLIST</h1>
    <p>FILTER CATEGORY</p>

    <form method="get">
    <select name="category">
    <option value="">--SEMUA CATEGORY--</option> 
    <?php while ($kategori=mysqli_fetch_assoc($query2)): ?>
        <div action ="class">
            <option value="<?= $kategory['id_category']; ?>"
            <?=($filter_category == $kategori['id_category']) ? 'selected'  :''?>>
            <?=$kategori['id_category'];?>
              </option>
            <?php endwhile;  ?>
           

      
    </select>
    </form>
</body>
</html>