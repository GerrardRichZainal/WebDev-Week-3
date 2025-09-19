<?php
include "connection.php";

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $gender = $_POST['gender'];
    $quotes = $_POST['quotes_favorit'];
    $kategori = $_POST['kategori'];

    // Upload foto
    $fotoName = $_FILES['foto']['name'];
    $fotoTmp  = $_FILES['foto']['tmp_name'];
    $uploadDir = "../minggu2/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $targetFile = $uploadDir . basename($fotoName);

    if (move_uploaded_file($fotoTmp, $targetFile)) {
        $sql = "INSERT INTO user (nama, gender, quotes_favorit, kategori, foto, dibuat) 
                VALUES ('$nama', '$gender', '$quotes', '$kategori', '$fotoName', NOW())";

        if (mysqli_query($conn, $sql)) {
            header("Location: tampilan.php");
            exit();
        } else {
            echo "<p>❌ Error: " . mysqli_error($conn) . "</p>";
        }
    } else {
        echo "<p>❌ Upload foto gagal.</p>";
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #E6E6FA; /* lilac muda */
            margin: 0;
            padding: 0;
        }
        .container {
            width: 450px;
            margin: 50px auto;
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        h2 {
            text-align: center;
            color: #4B0082;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
            color: #333;
        }
        input[type="text"],
        select,
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            transition: 0.3s;
        }
        input:focus, select:focus, textarea:focus {
            border-color: #9370DB;
            outline: none;
            box-shadow: 0 0 6px rgba(147,112,219,0.6);
        }
        button {
            width: 100%;
            padding: 12px;
            background: #9370DB;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #6A5ACD;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #4B0082;
            font-weight: bold;
            transition: 0.3s;
        }
        .back-link:hover {
            color: #9370DB;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tambah User</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>Nama:</label>
            <input type="text" name="nama" required>

            <label>Gender:</label>
            <select name="gender" required>
                <option value="">--Pilih Gender--</option>
                <option value="Laki - Laki">Laki - Laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>

            <label>Quotes Favorit:</label>
            <textarea name="quotes_favorit" rows="3" required></textarea>

            <label>Kategori:</label>
            <select name="kategori" required>
                <option value="">--Pilih Kategori--</option>
                <option value="sukses">Sukses</option>
                <option value="belajar">Belajar</option>
                <option value="hidup">Hidup</option>
            </select>

            <label>Foto:</label>
            <input type="file" name="foto" accept="image/*" required>

            <button type="submit" name="submit">Simpan</button>
        </form>
        <a href="tampilan.php" class="back-link">⬅️ Kembali ke Data User</a>
    </div>
</body>
</html>
