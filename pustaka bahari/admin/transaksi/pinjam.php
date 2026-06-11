<?php
require '../../functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../auth/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$buku_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$minutes = isset($_GET['minutes']) ? intval($_GET['minutes']) : 10;
$minutes = max(1, min(120, $minutes));

if ($buku_id <= 0) {
    header('Location: ../pages/user.php');
    exit;
}

$bookExists = query("SELECT id FROM buku WHERE id='$buku_id'");
if (empty($bookExists)) {
    header('Location: ../pages/user.php');
    exit;
}

$tanggal_pinjam = date('Y-m-d H:i:s');
$tanggal_kembali = date('Y-m-d H:i:s', strtotime('+' . $minutes . ' minutes'));

$status = 'menunggu';
$denda = 0;

$query = sprintf(
    "INSERT INTO peminjaman (`user_id`,`buku_id`,`tanggal_pinjam`,`tanggal_kembali`,`status`,`denda`) VALUES (%d, '%s', '%s', '%s', '%s', %d)",
    $user_id,
    mysqli_real_escape_string($conn, $buku_id),
    mysqli_real_escape_string($conn, $tanggal_pinjam),
    mysqli_real_escape_string($conn, $tanggal_kembali),
    mysqli_real_escape_string($conn, $status),
    $denda
);

if (!mysqli_query($conn, $query)) {
    die('Query error: ' . mysqli_error($conn));
}

header('Location: ../pages/user.php');