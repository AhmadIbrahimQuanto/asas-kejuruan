<?php
require '../../functions.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../../auth/login.php");
    exit;
}

$id = $_GET['id'];
$data = query("SELECT * FROM buku WHERE id=$id")[0];

if(isset($_POST['submit'])){
    $_POST['id'] = $id;

    if(edit($_POST, $_FILES) > 0){
        echo"
        <script>
        alert('Berhasil diupdate!');
        location='index.php';
        </script>";
    } else {
        echo "
        <script>
        alert('Tidak ada perubahan atau update gagal!');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit ke editan - Admin</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>

<div class="container">
    <h2>✏️ Edit Item</h2>

    <form method="post" enctype="multipart/form-data">
        <input type="text" name="no_buku" placeholder="Seri Buku" required>
        <input type="text" name="judul_buku" placeholder="Judul Buku" required>
        <input type="text" name="pengarang" placeholder="pengarang" required>
        <input type="date" name="tahun_terbit" placeholder="Tahun Terbit Buku" required>
        
        <div style="margin: 10px 0;">
            <p><strong>cover_buku Saat Ini:</strong></p>
            <?php if($data['cover_buku'] && file_exists("../../img/" . $data['cover_buku'])): ?>
                <img src="../../img/<?= htmlspecialchars($data['cover_buku']); ?>" alt="" width="150" style="border-radius: 12px;">
                <p style="font-size: 12px; color: gray;"><?= $data['cover_buku']; ?></p>
            <?php else: ?>
                <p style="color: red;">Tidak ada cover_buku</p>
            <?php endif; ?>
        </div>
        
        <input type="file" name="cover_buku">
        <small style="color: gray;">Kosongkan jika tidak ingin mengganti cover_buku</small>
        
        <button name="submit">Update</button>
        <a href="index.php" class="btn-back">Kembali</a>
    </form>
</div>

</body>
</html>