<?php
/**
 * Kerangka tampilan halaman publik STM Application.
 * Gaya mengikuti contoh pemilik: bilah hijau-emas di atas, kertas krem, aksen emas.
 */

/** Bilah atas aplikasi (dipakai semua halaman publik). */
function app_atas_bar(bool $denganSisi = false, string $aktif = ''): void
{
    $namaApp = setting('app_nama', APP_NAME);
    $subjudul = setting('app_subjudul', SUBJUDUL_BAWAAN);
    $slogan = setting('slogan_beranda', SLOGAN_BAWAAN);
    // Tombol Login TIDAK dicetak lagi (permintaan pemilik); panel hanya muncul bila
    // Super Admin sudah masuk, sehingga pengunjung umum melihat bilah tanpa tombol masuk.
    $panel = user_saat_ini() ? 'admin.php' : '';
    $cari = trim((string)($_GET['cari'] ?? ''));
    ?>
<header class="app-atas">
    <div class="app-atas-isi">
        <?php /* Merek bilah atas sengaja tetap "STM Application" (sesuai contoh pemilik);
                 setelan app_nama dipakai untuk judul halaman, kaki halaman, dan pesan. */ ?>
        <a class="app-merek" href="index.php">
            <img class="app-lambang<?= logo_bawaan() ? '' : ' app-lambang-unggahan' ?>" src="<?= e(logo_tampil()) ?>" alt="Lambang <?= e($namaApp) ?>" width="56" height="56">
            <span class="app-merek-teks">
                <strong>STM <em>Application</em></strong>
                <small><?= e($subjudul) ?></small>
            </span>
        </a>
        <p class="app-slogan"><?= nl2br(e($slogan)) ?></p>
        <div class="app-aksi">
            <form class="app-cari" action="cari.php" method="get" role="search">
                <input type="search" name="cari" value="<?= e($cari) ?>" placeholder="Cari menu..." aria-label="Cari bacaan">
                <button type="submit" aria-label="Cari"><?= ikon('cari', 18) ?></button>
            </form>
            <?php if ($panel !== ''): ?>
                <a class="app-login" href="<?= e($panel) ?>"><?= ikon('orang', 18) ?> <span>Panel</span></a>
            <?php endif; ?>
            <?php if ($denganSisi): ?>
                <button type="button" class="app-menu-btn" id="tombolSisi" aria-label="Buka menu" aria-expanded="false" aria-controls="sisiApp">
                    <span></span><span></span><span></span>
                </button>
            <?php endif; ?>
        </div>
    </div>
</header>
    <?php
}

/** Kaki halaman + tirai + skrip penutup. */
function situs_bawah(): void
{
    $namaApp = setting('app_nama', APP_NAME);
    $kredit = setting('kredit_teks', KREDIT_BAWAAN);
    ?>
<footer class="situs-bawah">
    <div class="wadah situs-bawah-isi">
        <div class="situs-bawah-kaki">
            <span>
                &copy; <?= date('Y') ?> <?= e($namaApp) ?>
                <?php if ($kredit !== ''): ?><span class="situs-bawah-kredit"><?= e($kredit) ?></span><?php endif; ?>
            </span>
            <span>versi <?= e(APP_VERSION) ?></span>
        </div>
    </div>
</footer>
<div class="app-tirai" id="tiraiSisi" hidden></div>
<script src="<?= e(aset('assets/app.js')) ?>"></script>
</body>
</html>
    <?php
}

/** Halaman publik biasa (tanpa bilah sisi). */
function halaman_atas(string $judul, array $opsi = []): void
{
    $namaApp = setting('app_nama', APP_NAME);
    $slogan = setting('app_slogan', APP_SUB);
    $badanKlas = $opsi['badan_klas'] ?? '';
    $tanpaAtas = !empty($opsi['tanpa_atas']);
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($judul) ?> — <?= e($namaApp) ?></title>
<meta name="description" content="<?= e($slogan) ?>">
<meta name="theme-color" content="#0A5A2B">
<link rel="icon" href="<?= e(logo_tampil()) ?>"<?= logo_bawaan() ? ' type="image/svg+xml"' : '' ?>>
<link rel="stylesheet" href="<?= e(aset('assets/style.css')) ?>">
</head>
<body class="<?= e($badanKlas) ?>">
<?php if (!$tanpaAtas) { app_atas_bar(false, $opsi['aktif'] ?? ''); } ?>
<main class="isi-utama">
    <?php
}

function halaman_bawah(): void
{
    ?>
</main>
    <?php
    situs_bawah();
}

/** Ornamen pembatas bergaya mushaf. */
function ornamen(string $kelas = ''): string
{
    return '<div class="ornamen ' . e($kelas) . '" aria-hidden="true">'
        . '<span class="ornamen-garis"></span>'
        . '<svg viewBox="0 0 40 40" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.3">'
        . '<path d="M20 3 26 12 37 20 26 28 20 37 14 28 3 20 14 12Z"/><circle cx="20" cy="20" r="4.2"/></svg>'
        . '<span class="ornamen-garis"></span></div>';
}
