<?php
require_once __DIR__ . '/config/auth.php';

if (current_user() !== null) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = ($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $statement = db()->prepare('SELECT user_id, password FROM users WHERE username = ?');
    $statement->execute([$username]);
    $row = $statement->fetch();
    if ($row && password_verify($password, $row['password'])) {
        $_SESSION['user_id'] = $row['user_id'];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk . Aplikasi daftar tugas dan belajar mahasiswa</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/login.css">
</head>

<body>
    <header class="topbar">
        <div>
            <h1 class="app-tittle">Aplikasi Daftar Tugas dan Belajar Mahasiswa</h1>
        </div>
    </header>

    <main class="auth">
        <section class="card">
            <h3>Masuk</h3>
            <form method="post" novalidate>
                <div class="field">
                    <label for="username">username</label>
                    <input id="username" name="username" value="<? e($username) ?>" autocomplete="username" required
                        autofocus>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required>
                </div>
                <?php if ($error): ?>
                    <div class="error">
                        <?= e($error) ?>
                    </div> <?php endif; ?>
                <div class="action">
                    <button type="submit" class="btn btn-primary">Masuk</button>
                </div>
            </form>
        </section>
    </main>
</body>

</html>