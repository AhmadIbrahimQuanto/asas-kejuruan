<?php
require '../functions.php';

if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){
    header("Location: ../admin/pages/admin.php");
    exit;
}

if(isset($_POST['login'])){
    if(login_admin($_POST)){
        header("Location: ../admin/pages/admin.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Travel Mania</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
    <h2>🔐 Login</h2>
    <p>Masuk ke akun Perpustakaan Digital Anda</p>

    <?php if(isset($error)): ?>
        <div class="alert alert-error"><?= $error; ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>

    <div class="auth-link">
        <p>Belum punya akun? <a href="register.php">Register di sini</a></p>
        <a href="../index.php">← Kembali ke Home</a>
    </div>
</div>

</body>
</html>