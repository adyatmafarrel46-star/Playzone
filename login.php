<?php
session_start();

// akun contoh: admin / playzone123
$akun = 'admin';
$hash = '$2y$10$4TZYbUy04URTQpjWaLbA5u0AutYV5uybdp.ov6Tb1lc15D/o40I9C';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (($_POST['username'] ?? '') === $akun && password_verify($_POST['password'] ?? '', $hash)) {
        session_regenerate_id(true);
        $_SESSION['username'] = $akun;
        header("Location: daftar.php");
        exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - PLAYZONE</title>
   <link rel="stylesheet" href="/playzone/style.css?v=2">
</head>
<body>

<header>
    <h2>PLAYZONE</h2>
    <nav>
        <a href="index.html">Beranda</a>
        <a href="daftar.php">Daftar PS</a>
        <a href="login.php">Login</a>
    </nav>
</header>

<section class="hero">
    <h1>LOGIN PLAYZONE</h1>

    <?php if ($error) : ?>
        <p><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <p>Username</p>
        <input type="text" name="username" placeholder="Masukkan username" required>

        <br><br>

        <p>Password</p>
        <input type="password" name="password" placeholder="Masukkan password" required>

        <br><br>

        <button type="submit" class="btn">Login</button>
    </form>
</section>

</body>
</html>