<?php
include "koneksi.php";
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$filter_category = $_GET['category'] ?? '';
$filter_status   = $_GET['status'] ?? '';
$filter_favorit = $_GET['favorit'] ?? '';


$sql = "SELECT todo.id_todo, todo.title, todo.description, 
        todo.status, todo.favorit, category.category 
        FROM todo 
        JOIN category ON todo.id_category = category.id_category";

 
$conditions = [];

if ($filter_category != '') {
    $conditions[] = "todo.id_category = '$filter_category'";
}

if ($filter_status != '') {
    $conditions[] = "todo.status = '$filter_status'";
}
if ($filter_favorit == '1') {
    $conditions[] = "todo.favorit = 1";
}


if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$query = mysqli_query($koneksi, $sql);

$sql2 = "SELECT * FROM category";
$query2 = mysqli_query($koneksi, $sql2);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TO DO LIST</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

<h1>TODOLIST</h1>

<form method="GET">
    <select name="category">
        <option value="">-- Semua Category --</option>
        <?php while ($kategori = mysqli_fetch_assoc($query2)): ?>
            <option value="<?= $kategori['id_category']; ?>"
                <?= ($filter_category == $kategori['id_category']) ? 'selected' : '' ?>>
                <?= $kategori['category']; ?>
            </option>
        <?php endwhile; ?>
    </select>

   
    <select name="favorit">
        <option value="">-- Semua --</option>
        <option value="1" <?= ($filter_favorit == '1') ? 'selected' : '' ?>>
            Favorit 
        </option>
    </select>

  
    <select name="status">
        <option value="">-- Semua Status --</option>
        <option value="pending" <?= ($filter_status == 'pending') ? 'selected' : '' ?>>
            Pending
        </option>
        <option value="selesai" <?= ($filter_status == 'selesai') ? 'selected' : '' ?>>
            Done
        </option>
    </select>

    <button type="submit">Filter</button>
</form>


<br>

<a href="tambah.php">
    <button type="button">Tambah</button>
</a>
<a href="logout.php">
    <button type="button">Logout</button>
</a>

<hr>

<?php while ($todo = mysqli_fetch_assoc($query)): ?>
    <div class="todo-card">
        <h2><?= $todo['title']; ?></h2>
        <p><?= $todo['description']; ?></p>
        <p><b>Status:</b> <?= $todo['status']; ?></p>
        <p><b>Category:</b> <?= $todo['category']; ?></p>

        <div class="todo-card">
    <div style="text-align:right;">
        <a href="favorit.php?id_todo=<?= $todo['id_todo']; ?>">
            <?= ($todo['favorit'] == 1) ? '❤️' : '🤍'; ?>
        </a>
    </div>


        <div class="actions">
            <a href="hapus.php?id_todo=<?= $todo['id_todo']; ?>">
                <button>Hapus</button>
            </a>

            <a href="edit.php?id_todo=<?= $todo['id_todo']; ?>">
                <button>Edit</button>
            </a>
        </div>
    </div>
<?php endwhile; ?>

</body>  
</html>
