<?php
require '../../functions.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../../auth/login.php");
    exit;
}

if(isset($_POST['submit'])){
    if(tambah($_POST, $_FILES) > 0){
        echo "
        <script>
        alert('Data berhasil ditambahkan!');
        location='index.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah kesabuan - Admin</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>

<div class="container">
    <h2>➕ Tambah Serial Buku</h2>

    <form method="post" enctype="multipart/form-data">
        <input type="text" name="no_buku" placeholder="Seri Buku" required>
        <input type="text" name="judul_buku" placeholder="Judul Buku" required>
        <input type="text" name="pengarang" placeholder="pengarang" required>
        <input type="date" name="tahun_terbit" placeholder="Tahun Terbit Buku" required>
        <input type="file" name="cover_buku" required>
        <button name="submit">Tambah</button>
        <a href="index.php" class="btn-back">Kembali</a>
    </form>
</div>

</body>
</html>