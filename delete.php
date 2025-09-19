<?php
include "connection.php";

if (!isset($_GET['id'])) {
    header("Location: tampilan.php");
    exit();
}

$id = $_GET['id'];

// Ambil data user untuk ditampilkan
$result = mysqli_query($conn, "SELECT * FROM user WHERE id=$id");
$user = mysqli_fetch_assoc($result);

if (!$user) {
    header("Location: tampilan.php");
    exit();
}

// Jika tombol konfirmasi hapus ditekan
if (isset($_POST['confirm'])) {
    // Hapus foto lama
    if ($user['foto'] && file_exists("../minggu2/" . $user['foto'])) {
        unlink("../minggu2/" . $user['foto']);
    }

    mysqli_query($conn, "DELETE FROM user WHERE id=$id");

    header("Location: tampilan.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #E6E6FA; /* lilac muda */
            margin: 0;
            padding: 0;
        }
        .container {
            width: 400px;
            margin: 100px auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        h2 {
            color: #4B0082;
            margin-bottom: 15px;
        }
        p {
            font-size: 16px;
            color: #333;
        }
        img {
            margin: 15px 0;
            border-radius: 10px;
            border: 2px solid #ccc;
        }
        .btn {
            display: inline-block;
            padding: 10px 18px;
            margin: 10px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-danger {
            background: #DC143C;
            color: white;
            border: none;
        }
        .btn-danger:hover {
            background: #B22222;
        }
        .btn-cancel {
            background: #9370DB;
            color: white;
            text-decoration: none;
        }
        .btn-cancel:hover {
            background: #6A5ACD;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hapus User</h2>
        <p>Apakah Anda yakin ingin menghapus user berikut?</p>

        <strong><?= $user['nama'] ?></strong><br>
        <em><?= $user['gender'] ?> | <?= $user['kategori'] ?></em><br>
        <img src="../minggu2/<?= $user['foto'] ?>" width="120"><br>

        <form method="POST">
            <button type="submit" name="confirm" class="btn btn-danger">Ya, Hapus</button>
            <a href="tampilan.php" class="btn btn-cancel">Batal</a>
        </form>
    </div>
</body>
</html>
