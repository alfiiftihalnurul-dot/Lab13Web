
<?php
require_once __DIR__ . '/../../config.php';
include __DIR__ . '/../../template/header.php';
?>

<div class="container">

    <div class="page-title">
        <div>
            <h2>Daftar Artikel</h2>
            <p>Data artikel diambil melalui REST API menggunakan Fetch.</p>
        </div>

        <a href="<?= BASE_URL ?>/module/artikel/tambah.php" class="btn">
            + Tambah Artikel
        </a>
    </div>

    <div class="search-box">
        <input
            type="search"
            id="cari-artikel"
            placeholder="Cari judul atau isi artikel..."
            aria-label="Cari artikel"
        >
    </div>

    <p id="info-artikel" aria-live="polite"></p>

    <div id="daftar-artikel" aria-live="polite">
        Memuat data artikel...
    </div>

    <div id="pagination" aria-label="Navigasi halaman"></div>

</div>

<script src="<?= BASE_URL ?>/assets/js/artikel-list.js" defer></script>

<?php include __DIR__ . '/../../template/footer.php'; ?>
