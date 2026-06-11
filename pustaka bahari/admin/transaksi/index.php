<?php
require '../../functions.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header('Location: ../../auth/login.php');
    exit;
}

$transactions = query("SELECT p.*, b.judul_buku, b.no_buku, u.nama_lengkap, u.nisn, u.email FROM peminjaman p JOIN buku b ON b.id = p.buku_id JOIN users u ON u.id = p.user_id ORDER BY p.id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kelola Peminjaman</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>

<div class="navbar">
    <h2>🤓 Kelola Peminjaman</h2>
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
    <h2>Daftar Peminjaman</h2>
    <p>Gunakan tombol di kanan untuk menyetujui atau menolak permintaan. Buku dikembalikan oleh user setelah disetujui.</p>
    <table class="table-modern">
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Buku</th>
                <th>Lama</th>
                <th>Pinjam</th>
                <th>Kembali</th>
                <th>Status</th>
                <th>Denda</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($transactions as $tx): ?>
                <?php
                    $start = strtotime($tx['tanggal_pinjam']);
                    $end = strtotime($tx['tanggal_kembali']);
                    $durationMinutes = max(1, ceil(($end - $start) / 60));
                ?>
                <tr>
                    <td><?= htmlspecialchars($tx['id']); ?></td>
                    <td><?= htmlspecialchars($tx['nama_lengkap']); ?><br><small><?= htmlspecialchars($tx['nisn']); ?></small></td>
                    <td><?= htmlspecialchars($tx['judul_buku']); ?><br><small><?= htmlspecialchars($tx['no_buku']); ?></small></td>
                    <td><?= htmlspecialchars($durationMinutes); ?> menit</td>
                    <td><?= htmlspecialchars($tx['tanggal_pinjam']); ?></td>
                    <td><?= htmlspecialchars($tx['tanggal_kembali']); ?></td>
                    <td><span class="status-badge status-<?= htmlspecialchars($tx['status']); ?>"><?= htmlspecialchars(ucfirst($tx['status'])); ?></span></td>
                    <?php
                        $displayDenda = $tx['denda'];
                        $overdueLabel = '';
                        // Only show the saved fine when the book has been returned.
                        if ($tx['status'] === 'dikembalikan' && $tx['denda'] > 0) {
                            $overdueLabel = ' <small>(telat)</small>';
                        }
                        ?>
                        <td>Rp <?= number_format($displayDenda, 0, ',', '.'); ?><?= $overdueLabel; ?></td>
                    <td class="action-group">
                        <?php if($tx['status'] === 'menunggu'): ?>
                            <a href="action.php?id=<?= htmlspecialchars($tx['id']); ?>&action=approve" class="btn edit">Setuju</a>
                            <a href="action.php?id=<?= htmlspecialchars($tx['id']); ?>&action=reject" class="btn delete">Tolak</a>
                        <?php elseif($tx['status'] === 'disetujui'): ?>
                            <span>Menunggu pengembalian</span>
                        <?php else: ?>
                            <span>Tidak ada aksi</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
