<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/layout.php';

if (user_saat_ini()) {
    redirect('admin.php');
}

$galat = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $username = trim((string)($_POST['username'] ?? ''));
    $sandi = (string)($_POST['sandi'] ?? '');

    if ($username === '' || $sandi === '') {
        $galat = 'Nama pengguna dan kata sandi wajib diisi.';
    } else {
        $st = db()->prepare('SELECT * FROM users WHERE username = ? AND aktif = 1');
        $st->execute([$username]);
        $u = $st->fetch();
        if ($u && password_verify($sandi, (string)$u['sandi'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$u['id'];
            catat_admin('masuk', 'Masuk panel super admin');
            flash('Selamat datang, ' . $u['nama'] . '.');
            redirect('admin.php');
        }
        $galat = 'Nama pengguna atau kata sandi tidak sesuai.';
    }
}

$namaApp = setting('app_nama', APP_NAME);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk Super Admin — <?= e($namaApp) ?></title>
<meta name="theme-color" content="#0A3B2C">
<link rel="icon" href="<?= e(logo_tampil()) ?>"<?= logo_bawaan() ? ' type="image/svg+xml"' : '' ?>>
<link rel="stylesheet" href="<?= e(aset('assets/style.css')) ?>">
</head>
<body>
<main class="masuk-latar">
    <div class="kartu masuk-kartu">
        <div class="masuk-lambang"><?= ikon('kunci', 26) ?></div>
        <h1>Panel Super Admin</h1>
        <p class="masuk-sub"><?= e(setting('lembaga_nama', $namaApp)) ?></p>

        <?= flash_tampil() ?>
        <?php if ($galat !== ''): ?><div class="alert alert-gagal"><?= e($galat) ?></div><?php endif; ?>

        <form method="post" action="masuk.php" autocomplete="on">
            <?= csrf_field() ?>
            <div class="form-baris">
                <label for="username">Nama Pengguna</label>
                <input class="isian" type="text" id="username" name="username" value="<?= e($username) ?>" required autofocus autocomplete="username">
            </div>
            <div class="form-baris">
                <label for="sandi">Kata Sandi</label>
                <input class="isian" type="password" id="sandi" name="sandi" required autocomplete="current-password">
            </div>
            <button class="tombol tombol-utama tombol-blok" type="submit"><?= ikon('kunci', 17) ?> Masuk</button>
        </form>

        <p class="masuk-kaki"><a href="index.php">&larr; Kembali ke halaman bacaan</a></p>
    </div>
</main>
<script src="<?= e(aset('assets/app.js')) ?>"></script>
</body>
</html>
