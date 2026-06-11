<?php
require '../../functions.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'user'){
    header("Location: ../../auth/login.php");
    exit;
}

$data = query("SELECT * FROM buku");
$loanHistory = query("SELECT p.*, b.judul_buku, b.no_buku, u.nama_lengkap, u.nisn FROM peminjaman p JOIN buku b ON b.id = p.buku_id JOIN users u ON u.id = p.user_id WHERE p.user_id='" . $_SESSION['user_id'] . "' ORDER BY p.id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan SMK 21 - Dashboard User</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>

<div class="navbar">
    <h2>Perpustakaan SMK 21</h2>
    <div class="profile-section">
        <div class="profile-icon">
            <?php 
            $userData = query("SELECT profil FROM users WHERE nisn='" . $_SESSION['nisn'] . "' LIMIT 1");
            $profil = isset($userData[0]['profil']) && $userData[0]['profil'] ? $userData[0]['profil'] : 'default-profile.png';
            ?>
            <img src="../../img/profil/<?= htmlspecialchars($profil); ?>" alt="profil">
        </div>
        <span>Halo, <?= htmlspecialchars($_SESSION['nisn']); ?></span>
        <a href="../../auth/logout.php">Logout</a>
    </div>
</div>
<div class="produk-container">
<?php foreach($data as $row): ?>
    <div class="card-produk">
        <img src="../../img/<?= htmlspecialchars($row['cover_buku']); ?>" alt="<?= htmlspecialchars($row['cover_buku']); ?>">
        <h3><?= htmlspecialchars($row['no_buku']); ?></h3>
        <h4><?= htmlspecialchars($row['judul_buku']); ?></h4>
        <h5><?= htmlspecialchars($row['pengarang']); ?></h5>
        <h5><?= htmlspecialchars($row['tahun_terbit']); ?></h5>
        <form class="pinjam-form" action="../transaksi/pinjam.php" method="get">
            <input type="hidden" name="id" value="<?= htmlspecialchars($row['id']); ?>">
            <label>Jumlah menit pinjam
                <input type="number" name="minutes" min="1" max="120" value="10" step="1" required>
                <small>pencet tombol "Pinjam" untuk mengajukan permintaan peminjaman</small>
            </label>
            <button class="btn-peminjaman" type="submit">Pinjam</button>
        </form>
    </div>
<?php endforeach; ?>
</div>

<div class="container-wide">
    <h2>Riwayat Peminjaman</h2>
    <table class="table-modern">
        <thead>
            <tr>
                <th>No.</th>
                <th>Buku</th>
                <th>Durasi</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Denda</th>
                <th>Pengembalian</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($loanHistory as $loan): ?>
                <?php
                    $start = strtotime($loan['tanggal_pinjam']);
                    $end = strtotime($loan['tanggal_kembali']);
                    $durationMinutes = max(1, ceil(($end - $start) / 60));
                    $displayDenda = $loan['denda'];
                    $overdueLabel = '';
                    // Do NOT compute dynamic fines at approval time. Show saved fine only after return.
                    if ($loan['status'] === 'dikembalikan' && $loan['denda'] > 0) {
                        $overdueLabel = ' <small>(telat)</small>';
                    }
                ?>
                <tr>
                    <td><?= htmlspecialchars($loan['id']); ?></td>
                    <td><?= htmlspecialchars($loan['judul_buku']); ?></td>
                    <td><?= htmlspecialchars($durationMinutes); ?> menit</td>
                    <td><?= htmlspecialchars($loan['tanggal_pinjam']); ?></td>
                    <td><?= htmlspecialchars($loan['tanggal_kembali']); ?></td>
                    <td><?= htmlspecialchars(ucfirst($loan['status'])); ?></td>
                    <td>Rp <?= number_format($displayDenda, 0, ',', '.'); ?><?= $overdueLabel; ?></td>
                    <td>
                        <?php if ($loan['status'] === 'disetujui'): ?>
                            <a href="../transaksi/action.php?id=<?= htmlspecialchars($loan['id']); ?>&action=return" class="btn">Kembalikan</a>
                        <?php else: ?>
                            <span>-</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>