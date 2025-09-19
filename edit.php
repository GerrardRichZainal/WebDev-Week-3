<?php
include "connection.php";

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM user WHERE id=$id");
$user = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $gender = $_POST['gender'];
    $quotes = $_POST['quotes_favorit'];
    $kategori = $_POST['kategori'];

    // Cek apakah ada foto baru
    if (!empty($_FILES['foto']['name'])) {
        $fotoName = $_FILES['foto']['name'];
        $fotoTmp  = $_FILES['foto']['tmp_name'];
        $uploadDir = "../minggu2/";
        $targetFile = $uploadDir . basename($fotoName);

        move_uploaded_file($fotoTmp, $targetFile);

        // Hapus foto lama
        if ($user['foto'] && file_exists("../minggu2/" . $user['foto'])) {
            unlink("../minggu2/" . $user['foto']);
        }

        $fotoUpdate = ", foto='$fotoName'";
    } else {
        $fotoUpdate = "";
    }

    $sql = "UPDATE user 
            SET nama='$nama', gender='$gender', quotes_favorit='$quotes', kategori='$kategori' $fotoUpdate 
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: tampilan.php");
        exit();
    } else {
        echo "❌ Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #E6E6FA; /* lilac muda */
            margin: 0;
            padding: 0;
        }
        .container {
            width: 420px;
            margin: 50px auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #4B0082; /* ungu lebih tua */
        }
        label {
            font-weight: bold;
            color: #333;
        }
        input[type="text"], select, textarea, input[type="file"] {
            width: 100%;
            padding: 8px;
            margin: 6px 0 15px 0;
            border: 1px solid #aaa;
            border-radius: 8px;
            box-sizing: border-box;
        }
        textarea {
            resize: none;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #9370DB; /* ungu lembut */
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #6A5ACD; /* ungu sedikit lebih gelap */
        }
        .preview {
            text-align: center;
            margin-top: 10px;
        }
        .preview img {
            border-radius: 10px;
            border: 2px solid #ccc;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit User</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>Nama:</label>
            <input type="text" name="nama" value="<?= $user['nama'] ?>" required>

            <label>Gender:</label>
            <select name="gender" required>
                <option value="Laki - Laki" <?= ($user['gender']=="Laki - Laki")?"selected":"" ?>>Laki - Laki</option>
                <option value="Perempuan" <?= ($user['gender']=="Perempuan")?"selected":"" ?>>Perempuan</option>
            </select>

            <label>Quotes Favorit:</label>
            <textarea name="quotes_favorit" rows="3" required><?= $user['quotes_favorit'] ?></textarea>

            <label>Kategori:</label>
            <select name="kategori" required>
                <option value="sukses" <?= ($user['kategori']=="sukses")?"selected":"" ?>>Sukses</option>
                <option value="belajar" <?= ($user['kategori']=="belajar")?"selected":"" ?>>Belajar</option>
                <option value="hidup" <?= ($user['kategori']=="hidup")?"selected":"" ?>>Hidup</option>
            </select>

            <label>Foto:</label>
            <input type="file" name="foto" accept="image/*">
            <div class="preview">
                <img src="../minggu2/<?= $user['foto'] ?>" width="120">
            </div>

            <button type="submit" name="update">Update</button>
        </form>
    </div>
</body>
</html>
