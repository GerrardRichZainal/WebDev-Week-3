<?php
include "connection.php";

// Konfigurasi jumlah data per halaman
$limit = 20;

// Halaman aktif
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// Hitung offset
$offset = ($page - 1) * $limit;

// Ambil total data
$totalResult = mysqli_query($conn, "SELECT COUNT(*) as total FROM user");
$totalRow = mysqli_fetch_assoc($totalResult);
$totalData = $totalRow['total'];

// Hitung total halaman
$totalPage = ceil($totalData / $limit);

// Ambil data sesuai halaman
$result = mysqli_query($conn, "SELECT * FROM user ORDER BY id ASC LIMIT $limit OFFSET $offset");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #E6E6FA; /* lilac muda */
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            margin: 30px auto;
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        h2 {
            text-align: center;
            color: #4B0082;
            margin-bottom: 20px;
        }
        .add-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 15px;
            background: #9370DB;
            color: white;
            font-weight: bold;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s;
        }
        .add-btn:hover {
            background: #6A5ACD;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ccc;
        }
        th {
            background: #9370DB;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        tr:hover {
            background: #f1e6ff;
        }
        img {
            border-radius: 8px;
        }
        .action a {
            text-decoration: none;
            padding: 6px 12px;
            margin: 2px;
            border-radius: 6px;
            font-weight: bold;
            transition: 0.3s;
        }
        .edit-btn {
            background: #FFD700;
            color: #333;
        }
        .edit-btn:hover {
            background: #FFC107;
        }
        .delete-btn {
            background: #FF6B6B;
            color: white;
        }
        .delete-btn:hover {
            background: #E63946;
        }
        .pagination {
            text-align: center;
            margin-top: 15px;
        }
        .pagination a, .pagination strong {
            margin: 0 5px;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 6px;
            background: #9370DB;
            color: white;
            transition: 0.3s;
        }
        .pagination a:hover {
            background: #6A5ACD;
        }
        .pagination strong {
            background: #4B0082;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📋 Data User</h2>
        <a href="tambah_user.php" class="add-btn">+ Tambah User</a>

        <table>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Gender</th>
                <th>Quotes Favorit</th>
                <th>Kategori</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['gender'] ?></td>
                <td><?= $row['quotes_favorit'] ?></td>
                <td><?= $row['kategori'] ?></td>
                <td><img src="../minggu2/<?= $row['foto'] ?>" width="80"></td>
                <td class="action">
                    <a href="edit.php?id=<?= $row['id'] ?>" class="edit-btn">✏ Edit</a>
                    <a href="delete.php?id=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Yakin mau hapus?')">🗑 Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            <?php if ($page > 1) { ?>
                <a href="?page=<?= $page - 1 ?>">⬅ Prev</a>
            <?php } ?>

            <?php for ($i = 1; $i <= $totalPage; $i++) { ?>
                <?php if ($i == $page) { ?>
                    <strong><?= $i ?></strong>
                <?php } else { ?>
                    <a href="?page=<?= $i ?>"><?= $i ?></a>
                <?php } ?>
            <?php } ?>

            <?php if ($page < $totalPage) { ?>
                <a href="?page=<?= $page + 1 ?>">Next ➡</a>
            <?php } ?>
        </div>
    </div>
</body>
</html>
