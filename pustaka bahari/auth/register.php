<?php
require '../functions.php';

if(isset($_POST['register'])){
    $result = register($_POST, $_FILES);
    if($result > 0){
        echo "
        <script>
        alert('Register berhasil! Silakan login.');
        location='login.php';
        </script>";
    } else if($result == 0) {
        $error = "nama_lengkap atau Email sudah terdaftar!";
    } else {
        $error = "Gagal mendaftar. Silakan coba lagi.";
    }
    
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Travel Mania</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>





<div class="container">
    <h2>📝 Register</h2>
    <p>Buat akun Travel Mania baru</p>

    <?php if(isset($error)): ?>
        <div class="alert alert-error"><?= $error; ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="kelas" placeholder="Kelas" required>
        <input type="text" name="nisn" placeholder="NISN" required>
        <input type="text" name="nis" placeholder="NIS" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="password2" placeholder="Konfirmasi Password" required>
        
        <div style="margin: 15px 0;">
            <label style="color: #94a3b8; font-weight: 500;">📷 Foto Profil (Opsional)</label>
            <input type="file" name="profil" accept="image/*" style="margin-top: 8px;">
            <small style="color: #94a3b8;">Format: JPG, JPEG, PNG (Max 2MB)</small>
        </div>

        <button name="register">Register</button>
    </form>

    <div class="auth-link">
        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
        <a href="../index.php">← Kembali ke Home</a>
    </div>
</div>

</body>
</html>