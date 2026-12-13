<?php

require '../config/koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (
        !preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)
        || strlen($password) < 8
        || strlen($password) > 72
    ) {
        $error = 'Username 3–50 karakter alfanumerik/underscore, password 8–72 byte.';
    } else {
        try {
            q(
                'INSERT INTO users(username, password) VALUES (?, ?)',
                [$username, password_hash($password, PASSWORD_DEFAULT)]
            );
            go('login.php');
        } catch (PDOException $exception) {
            $error = 'Username tidak tersedia.';
        }
    }
}

layout('Buat akun Inventaris');
?>

<section class="panel narrow">
    <?php if ($error): ?>
        <?php err($error); ?>
    <?php endif; ?>

    <form method="post">
        <?php field(); ?>

        <label>
            Username
            <input name="username" required maxlength="50">
        </label>
        <label>
            Password
            <input name="password" type="password" required minlength="8">
        </label>
        <button>Daftar</button>
    </form>

    <p><a href="login.php">Kembali ke login</a></p>
</section>

<?php endpage(); ?>
