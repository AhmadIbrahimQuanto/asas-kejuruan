<?php
require '../../functions.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../../auth/login.php");
    exit;
}

$data = query("SELECT * FROM buku");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Keberangkatan - Admin</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>

<div class="navbar">
    <h2>📋 Kelola Perpustakaan</h2>
    <div class="profile-section">
        <div class="profile-icon">
            <?php 
            $adminData = query("SELECT profil FROM users WHERE email='" . $_SESSION['email'] . "' LIMIT 1");
            $profil = isset($adminData[0]['profil']) && $adminData[0]['profil'] ? $adminData[0]['profil'] : 'default-profile.png';
            ?>
            <img src="../../img/profil/<?= htmlspecialchars($profil); ?>" alt="profil">
        </div>
        <span><?= htmlspecialchars($_SESSION['email']); ?></span>
                <a href="../pages/admin.php">Dashboard</a>
    </div>
</div>


<div class="container-wide">
    <a class="btn" href="tambah.php">+ Tambah Serial Buku</a>

    <table class="table-modern">
        <thead>
            <tr>
                <th>No</th>
                <th>Seri Buku</th>
                <th>Judul Buku</th>
                <th>Pengarang</th>
                <th>Tahun Terbit</th>
                <th>Cover Buku</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php $no = 1; foreach($data as $row): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['no_buku']); ?></td>
                <td><?= htmlspecialchars($row['judul_buku']); ?></td>
                <td><?= htmlspecialchars($row['pengarang']); ?></td>
                <td><?= htmlspecialchars($row['tahun_terbit']); ?></td>
                <td>
                    <?php if($row['cover_buku'] && file_exists("../../img/" . $row['cover_buku'])): ?>
                        <img src="../../img/<?= htmlspecialchars($row['cover_buku']); ?>" alt="" width="70" height="70">
                    <?php else: ?>
                        <span style="color: red;">No Image</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn edit">Edit</a>
                    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn delete" onclick="return confirm('Yakin ingin menghapus item ini?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>