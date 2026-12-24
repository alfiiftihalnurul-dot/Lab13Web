
<?php

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../class/Auth.php';

Auth::startSession();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $conn = $database->getConnection();

    $stmt = $conn->prepare(
        "SELECT id_user, password FROM users WHERE username = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            Auth::login($user['id_user']);

            header('Location: ../../index.php');
            exit;

        } else {

            $error = 'Username atau password salah!';

        }

    } else {

        $error = 'Username atau password salah!';

    }
}

include __DIR__ . '/../../template/header.php';

?>

<main>
<div class="container">

    <h2>Login Pengguna</h2>
    <br>

    <?php if (isset($_GET['daftar'])): ?>
        <p style="color:green;">
            Registrasi berhasil. Silakan login.
        </p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        
<label for="username">Username</label>
<br><br>

<input type="text"
       id="username"
       name="username"
       required
       style="width:100%;padding:12px;">

<br><br>

<label for="password">Password</label>
<br><br>

<input type="password"
       id="password"
       name="password"
       required
       style="width:100%;padding:12px;">


        <button type="submit" class="btn">
            Login
        </button>

        <a href="register.php" class="btn">
            Registrasi
        </a>

    </form>

</div>

</div>
</main>

<?php include __DIR__ . '/../../template/footer.php'; ?>
