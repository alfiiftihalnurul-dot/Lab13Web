
<?php
if (!defined('BASE_URL')) {
    define('BASE_URL', '/Lab12Artikel');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Artikel</title>
    <link rel="stylesheet"
          href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<header class="header">
    <h1>Manajemen Artikel</h1>
    <p>Praktikum 12 - Integrasi API dan Web Dinamis</p>
</header>


<nav class="navbar">
    <a href="<?= BASE_URL ?>/">Beranda</a>
    <a href="<?= BASE_URL ?>/">Daftar Artikel</a>

    <a href="<?= BASE_URL ?>/module/auth/login.php">
        Login
    </a>

    <a href="<?= BASE_URL ?>/module/auth/register.php">
        Registrasi
    </a>

    <a href="<?= BASE_URL ?>/module/auth/logout.php">
        Logout
    </a>
</nav>

