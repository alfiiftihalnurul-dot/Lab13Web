
<?php

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../class/Auth.php';

Auth::startSession();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama === '' || $username === '' || $password === '') {

        $error = 'Semua kolom wajib diisi!';

    } elseif (strlen($password) < 8) {

        $error = 'Password minimal 8 karakter!';

    } else {

        $conn = $database->getConnection();

        $cek = $conn->prepare(
            "SELECT id_user FROM users WHERE username = ?"
        );

        $cek->bind_param("s", $username);
        $cek->execute();

        $hasil = $cek->get_result();

        if ($hasil->num_rows > 0) {

            $error = 'Username sudah digunakan!';

        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (nama, username, password)
                 VALUES (?, ?, ?)"
            );

            $stmt->bind_param("sss", $nama, $username, $hash);

            if ($stmt->execute()) {

                header('Location: login.php?daftar=berhasil');
                exit;

            } else {

                $error = 'Registrasi gagal dilakukan.';

            }
        }
    }
}

include __DIR__ . '/../../template/header.php';

?>

<div class="container">

    <h2>Registrasi Pengguna</h2>
    <br>

    <?php if ($error): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Nama Lengkap</label>
        <br><br>
        <input type="text" name="nama" required
               style="width:100%;padding:12px;">

        <br><br>

        <label>Username</label>
        <br><br>
        <input type="text" name="username" required
               style="width:100%;padding:12px;">

        <br><br>

        <label>Password</label>
        <br><br>
        <input type="password" name="password" required
               minlength="8"
               style="width:100%;padding:12px;">

        <br><br>

        <button type="submit" class="btn">
            Daftar
        </button>

        <a href="login.php" class="btn">Login</a>

    </form>

</div>

<?php include __DIR__ . '/../../template/footer.php'; ?>
