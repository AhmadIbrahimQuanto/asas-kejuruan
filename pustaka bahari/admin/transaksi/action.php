<?php
require '../../functions.php';

if(!isset($_SESSION['role'])){
    header('Location: ../../auth/login.php');
    exit;
}

$role = $_SESSION['role'];
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($id <= 0) {
    header('Location: ' . ($role === 'admin' ? 'index.php' : '../pages/user.php'));
    exit;
}

$transaction = query("SELECT * FROM peminjaman WHERE id='$id'");
if (empty($transaction)) {
    header('Location: ' . ($role === 'admin' ? 'index.php' : '../pages/user.php'));
    exit;
}

$transaction = $transaction[0];

if ($action === 'approve' || $action === 'reject') {
    if ($role !== 'admin') {
        header('Location: ../pages/user.php');
        exit;
    }
} elseif ($action === 'return') {
    if ($role !== 'user' || $transaction['user_id'] != $_SESSION['user_id'] || $transaction['status'] !== 'disetujui') {
        header('Location: ../pages/user.php');
        exit;
    }
} else {
    header('Location: ' . ($role === 'admin' ? 'index.php' : '../pages/user.php'));
    exit;
}

switch ($action) {
    case 'approve':
        mysqli_query($conn, "UPDATE peminjaman SET status='disetujui' WHERE id='$id'");
        break;
    case 'reject':
        mysqli_query($conn, "UPDATE peminjaman SET status='ditolak' WHERE id='$id'");
        break;
    case 'return':
        $today = date('Y-m-d H:i:s');
        $due = $transaction['tanggal_kembali'];
        $lateMinutes = max(0, ceil((strtotime($today) - strtotime($due)) / 60));
        $denda = $lateMinutes > 0 ? 5000 : 0;
        mysqli_query($conn, "UPDATE peminjaman SET status='dikembalikan', denda='$denda' WHERE id='$id'");
        break;
}

header('Location: ' . ($role === 'admin' ? 'index.php' : '../pages/user.php'));

