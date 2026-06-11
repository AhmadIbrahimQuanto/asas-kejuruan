<?php

require '../functions.php';

$conn = mysqli_connect("localhost", "root", "", "pustaka_21");
?>

    <link rel="stylesheet" href="../css/style.css">

<body class="auth">
<div class="container">
    <h2>🔐 Login</h2>
    <p>Masuk ke akun Perpustakaan Digital Anda</p>

    <?php if(isset($error)): ?>
        <div class="alert alert-error"><?= $error; ?></div>
    <?php endif; ?>

<div class="auth-box">

    <form method="post">

        <h2>Metode Login : </h2>

        <a href="../auth/login_user.php">User</a>
        <br>
        <a href="../auth/login_admin.php">Admin</a> 

        <p class="auth-text">
            Belum punya akun? 
            <a href="../auth/register.php">Daftar</a>
        </p>

    </form>

</div>
