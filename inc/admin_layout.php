<?php
/**
 * Kerangka tampilan panel Super Admin.
 */

function admin_atas(string $judul, string $keterangan, string $aktif = '', string $aksi = ''): void
{
    $u = user_saat_ini();
    $namaApp = setting('app_nama', APP_NAME);
    $logo = setting('logo_url');
    $inisial = strtoupper(substr(trim((string)($u['nama'] ?? 'S')), 0, 1));
    $menu = [
        ['admin.php', 'Dasbor', 'daftar', 'dasbor'],
        ['admin_bacaan.php', 'Tambah Bacaan', 'unggah', 'tambah'],
        ['admin_kategori.php', 'Kategori', 'surat', 'kategori'],
        ['admin_pengaturan.php', 'Pengaturan Tampilan', 'setelan', 'pengaturan'],
        ['admin_akun.php', 'Akun Saya', 'kunci', 'akun'],
    ];
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> — Panel <?= e($namaApp) ?></title>
<meta name="theme-color" content="#0A3B2C">
<link rel="icon" href="<?= e(logo_tampil()) ?>"<?= logo_bawaan() ? ' type="image/svg+xml"' : '' ?>>
<link rel="stylesheet" href="<?= e(aset('assets/style.css')) ?>">
</head>
<body class="admin-badan">
<div class="admin-tata">
    <aside class="admin-sisi">
        <div class="admin-merek">
            <span class="merek-lambang"><?php if ($logo !== ''): ?><img src="<?= e($logo) ?>" alt="Logo"><?php else: ?><span class="merek-monogram">ST</span><?php endif; ?></span>
            <span>
                <strong><?= e($namaApp) ?></strong>
                <small>Panel Super Admin</small>
            </span>
        </div>
        <nav class="admin-nav">
            <span class="nav-judul">Kelola Bacaan</span>
            <?php foreach ($menu as $m): ?>
                <a href="<?= e($m[0]) ?>" class="<?= $aktif === $m[3] ? 'aktif' : '' ?>"><?= ikon($m[2], 17) ?> <?= e($m[1]) ?></a>
            <?php endforeach; ?>
            <span class="nav-judul">Lainnya</span>
            <a href="index.php" target="_blank" rel="noopener"><?= ikon('layar', 17) ?> Lihat Halaman Publik</a>
        </nav>
        <div class="admin-sisi-kaki">
            <div class="admin-akun">
                <span class="avatar"><?= e($inisial) ?></span>
                <span><?= e($u['nama'] ?? '') ?><br><small style="opacity:.7">Super Admin</small></span>
            </div>
            <a class="admin-nav-keluar" href="keluar.php"><?= ikon('keluar', 16) ?> Keluar</a>
        </div>
    </aside>
    <div class="admin-utama">
        <header class="admin-atas">
            <div>
                <h1><?= e($judul) ?></h1>
                <small><?= e($keterangan) ?></small>
            </div>
            <div class="admin-atas-aksi"><?= $aksi ?></div>
        </header>
        <div class="admin-isi">
            <?php
            }

            function admin_bawah(): void
            {
                ?>
        </div>
    </div>
</div>
<script src="<?= e(aset('assets/app.js')) ?>"></script>
</body>
</html>
                <?php
            }

            /** Peringatan bila kata sandi masih bawaan. */
            function admin_peringatan_sandi(): string
            {
                if (!sandi_bawaan()) {
                    return '';
                }
                return '<div class="alert alert-gagal">Kata sandi akun masih bawaan (<strong>admin123</strong>). '
                    . 'Segera ganti melalui menu <a href="admin_akun.php">Akun Saya</a> agar panel tidak dapat dibuka orang lain.</div>';
            }
