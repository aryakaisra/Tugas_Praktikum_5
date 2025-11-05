<?php
session_start();
if (!isset($_SESSION['username'])) {
    echo "<script>alert('Silakan login terlebih dahulu'); window.location='login.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div>Dashboard</div>
    <div class="hi">Hi, <?php echo $_SESSION['username']; ?></div>
</header>

<nav>
    <a href="index.php">Dashboard</a>
    <a href="makanan.php">Makanan Khas</a>
    <a href="logout.php">Keluar</a>
</nav>

<div class="content">
    <h2>Anda telah berhasil login</h2>
</div>

<footer>FOOTER</footer>
</body>
</html>