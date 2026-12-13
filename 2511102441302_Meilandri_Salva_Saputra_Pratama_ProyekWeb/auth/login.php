<?php

require '../config/koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $user = q(
        'SELECT * FROM users WHERE username = ?',
        [$username]
    )->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $user['username'];
        go('../pages/dashboard.php');
    }

    $error = 'Username atau password salah.';
}

layout('Masuk ke Inventaris');
?>

<section class="panel narrow">
    <p>Masuk untuk mengelola aset laboratorium komputer.</p>

    <?php if ($error): ?>
        <?php err($error); ?>
    <?php endif; ?>

    <form method="post">
        <?php field(); ?>

        <label>
            Username
            <input name="username" required autocomplete="username">
        </label>
        <label>
            Password
            <input name="password" type="password" required autocomplete="current-password">
        </label>
        <button>Masuk</button>
    </form>

    <p>Belum punya akun? <a href="register.php">Daftar</a></p>
</section>

<?php endpage(); ?>
