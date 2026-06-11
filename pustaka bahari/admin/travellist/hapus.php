<?php
require '../../functions.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../../auth/login.php");
    exit;
}

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    
    if (hapus($id) > 0) {
        echo "
        <script>
        alert('Data Berhasil Dihapus');
        document.location.href = 'index.php';
        </script>
        ";
    } else {
        echo "
        <script>
        alert('Data Gagal Dihapus');
        document.location.href = 'index.php';
        </script>
        ";
    }
} else {
    header("Location: index.php");
    exit;
}
?>