
<?php

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../class/Auth.php';

// Mulai pemeriksaan session
Auth::startSession();

// Mencegah halaman tersimpan dalam cache browser
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Periksa apakah pengguna sudah login
if (!Auth::check()) {
    header('Location: ../auth/login.php');
    exit;
}

include __DIR__ . '/../../template/header.php';

?>


<div class="container">

    <div class="page-title">
        <h2>Tambah Artikel</h2>
    </div>

    <form id="form-artikel">

        <label>Judul Artikel</label>
        <br><br>

        <input
            type="text"
            id="judul"
            placeholder="Masukkan judul artikel"
            required
            style="width:100%;padding:12px;"
        >

        <br><br>

        <label>Isi Artikel</label>
        <br><br>

        <textarea
            id="isi"
            placeholder="Tuliskan isi artikel..."
            rows="8"
            required
            style="width:100%;padding:12px;"
        ></textarea>

        <br><br>

        <button type="submit" class="btn">
            Simpan Artikel
        </button>

        <a href="../../index.php" class="btn">
            Kembali
        </a>

    </form>

    <p id="pesan-api" aria-live="polite" style="margin-top:20px;"></p>

</div>

<script src="../../assets/js/artikel-api.js" defer></script>

<?php include __DIR__ . '/../../template/footer.php'; ?>
