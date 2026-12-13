<?php
/**
 * Kerangka HALAMAN DEPAN bergaya aplikasi (contoh pemilik):
 * bilah atas hijau + bilah sisi menu + panel utama.
 */

/** Warna ubin ikon Fitur Utama (bergilir). */
function ubin_warna(int $i): string
{
    $daftar = ['hijau', 'emas', 'tosca', 'rose', 'biru', 'ungu', 'limau', 'coklat'];
    return $daftar[$i % count($daftar)];
}

/** Bilah sisi menu halaman depan. */
function app_sisi(string $aktif = 'beranda'): void
{
    $kategori = kategori_list();
    ?>
<aside class="app-sisi" id="sisiApp" aria-label="Menu aplikasi">
    <nav class="app-nav">
        <a class="app-nav-item <?= $aktif === 'beranda' ? 'aktif' : '' ?>" href="index.php">
            <span class="app-nav-ikon"><?= ikon('rumah', 19) ?></span> Beranda
        </a>
        <?php foreach ($kategori as $k): ?>
            <a class="app-nav-item" href="kategori.php?k=<?= e(urlencode($k['slug'])) ?>">
                <span class="app-nav-ikon<?= kategori_ikon_unggahan($k) ? ' app-nav-ikon-gambar' : '' ?>"><?= kategori_ikon($k, 19) ?></span> <?= e($k['nama']) ?>
            </a>
        <?php endforeach; ?>
        <span class="app-nav-pisah" aria-hidden="true"></span>
        <a class="app-nav-item" href="#tentang">
            <span class="app-nav-ikon<?= tentang_ikon_unggahan() ? ' app-nav-ikon-gambar' : '' ?>"><?= tentang_ikon(19) ?></span> Tentang Aplikasi
        </a>
    </nav>
    <div class="app-sisi-hias" aria-hidden="true">
        <svg viewBox="0 0 240 120" preserveAspectRatio="none">
            <path d="M0 120V70c40-30 90-18 128-38 42-22 76-10 112 8v80Z" fill="currentColor" opacity=".12"/>
            <g fill="currentColor" opacity=".55">
                <path d="M24 120V92a10 10 0 0 1 20 0v28z"/>
                <path d="M52 120V82a26 26 0 0 1 52 0v38z"/>
                <rect x="74" y="44" width="6" height="10"/>
                <circle cx="77" cy="41" r="5"/>
                <path d="M112 120V88a12 12 0 0 1 24 0v32z"/>
                <path d="M146 120V78a30 30 0 0 1 60 0v42z"/>
                <rect x="173" y="36" width="6" height="12"/>
                <circle cx="176" cy="33" r="5.5"/>
                <path d="M214 120V94a9 9 0 0 1 18 0v26z"/>
            </g>
            <path d="M0 112c50-10 96 10 140 0s72-6 100 2v6H0Z" fill="currentColor" opacity=".35"/>
        </svg>
    </div>
</aside>
    <?php
}

/** Awal halaman depan (dokumen + bilah atas + bilah sisi). */
function beranda_atas(): void
{
    $namaApp = setting('app_nama', APP_NAME);
    $slogan = setting('app_slogan', APP_SUB);
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($namaApp) ?> — <?= e(setting('app_subjudul', SUBJUDUL_BAWAAN)) ?></title>
<meta name="description" content="<?= e($slogan) ?>">
<meta name="theme-color" content="#0A5A2B">
<link rel="icon" href="<?= e(logo_tampil()) ?>"<?= logo_bawaan() ? ' type="image/svg+xml"' : '' ?>>
<link rel="stylesheet" href="<?= e(aset('assets/style.css')) ?>">
</head>
<body class="beranda-badan">
<?php app_atas_bar(true, 'beranda'); ?>
<div class="app-wadah">
    <?php app_sisi('beranda'); ?>
    <main class="app-utama">
    <?php
}

function beranda_bawah(): void
{
    ?>
    </main>
</div>
    <?php
    situs_bawah();
}
