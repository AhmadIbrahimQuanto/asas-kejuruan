<?php
require '../../functions.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Perpustakaan SMK 21</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>

<div class="navbar">
    <h2> Admin Panel</h2>
    <div class="profile-section">
        <div class="profile-icon">
            <?php 
            $adminData = query("SELECT profil FROM users WHERE email='" . $_SESSION['email'] . "' LIMIT 1");
            $profil = isset($adminData[0]['profil']) && $adminData[0]['profil'] ? $adminData[0]['profil'] : 'default-profile.png';
            ?>
            <img src="../../img/profil/<?= htmlspecialchars($profil); ?>" alt="profil">
        </div>
        <span><?= htmlspecialchars($_SESSION['email']); ?></span>
    </div>
</div>

<div class="dashboard">
    <div class="card-admin">
        <h3>� Data Buku</h3>
        <p>Kelola koleksi buku perpustakaan</p>
        <a href="../travellist/index.php" class="btn">Lihat Data</a>
    </div>

    <div class="card-admin">
        <h3>📖 Penyewaan</h3>
        <p>Kelola data peminjaman buku</p>
        <a href="../transaksi/index.php" class="btn">Lihat Data</a>
    </div>

    <div class="card-admin">
        <h3>👤 Profil</h3>
        <p>Halo, <?= htmlspecialchars($_SESSION['email']); ?></p>
        <a href="../../auth/logout.php" class="btn logout">Logout</a>
    </div>
</div>

</body>
</html>