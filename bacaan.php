<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/layout.php';

$slug = trim((string)($_GET['b'] ?? ''));
$bacaan = $slug !== '' ? bacaan_by_slug($slug) : null;

if (!$bacaan || (int)$bacaan['tampil'] !== 1 || (int)$bacaan['selesai'] !== 1) {
    http_response_code(404);
    halaman_atas('Bacaan tidak ditemukan', ['aktif' => 'bacaan']);
    ?>
    <section class="bagian">
        <div class="wadah">
            <div class="kartu keadaan-kosong">
                <div class="ikon-kosong"><?= ikon('kitab', 26) ?></div>
                <h3>Bacaan tidak ditemukan</h3>
                <p>Bacaan yang Anda cari mungkin sudah dipindahkan atau belum selesai disiapkan.</p>
                <a class="tombol tombol-utama" href="index.php">Kembali ke Beranda</a>
            </div>
        </div>
    </section>
    <?php
    halaman_bawah();
    exit;
}

// Bacaan "rencana" (skema v15): judulnya sudah disiapkan pemilik tetapi isinya belum
// dikembangkan — tampilkan kartu "Masih dalam tahap pengembangan", bukan 404.
if (bacaan_tahap($bacaan)) {
    halaman_atas($bacaan['judul'], ['aktif' => 'bacaan']);
    ?>
    <section class="bagian">
        <div class="wadah">
            <div class="judul-bagian">
                <div class="judul-teks">
                    <span class="label-kecil"><?= e($bacaan['kategori_nama'] ?: 'Bacaan') ?></span>
                    <h2><?= e($bacaan['judul']) ?></h2>
                </div>
            </div>
            <div class="kartu keadaan-kosong keadaan-tahap" id="bacaanTahap">
                <div class="ikon-kosong"><?= ikon('kitab', 26) ?></div>
                <h3>Masih dalam tahap pengembangan</h3>
                <p>Bacaan <?= e($bacaan['judul']) ?> sudah terdaftar, tetapi isinya belum dapat dibuka.
                    Silakan kembali lagi nanti.</p>
                <?php if (!empty($bacaan['kategori_slug'])): ?>
                    <a class="tombol tombol-utama" href="kategori.php?k=<?= e(urlencode((string)$bacaan['kategori_slug'])) ?>">
                        <?= ikon('daftar', 16) ?> Lihat Daftar <?= e($bacaan['kategori_nama'] ?: 'Bacaan') ?>
                    </a>
                <?php else: ?>
                    <a class="tombol tombol-utama" href="index.php#fitur"><?= ikon('daftar', 16) ?> Telusuri Kategori Lain</a>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php
    halaman_bawah();
    exit;
}

// Hitung pembaca sekali per sesi per bacaan (tidak menggelembung saat muat ulang).
$kunciSesi = 'dibaca_' . (int)$bacaan['id'];
if (empty($_SESSION[$kunciSesi])) {
    bacaan_tambah_dibaca((int)$bacaan['id']);
    $_SESSION[$kunciSesi] = 1;
}
$lainnya = bacaan_lain((int)$bacaan['kategori_id'], (int)$bacaan['id'], 4);

// Jaring pengaman: isi bacaan Surat Pilihan disemai ulang bila basis data belum memuatnya
// (mis. penanda `.schema_ok` lebih baru daripada isi basis data karena migrasi terputus).
surat_pilihan_pastikan_terisi();

// Bacaan TEKS PER AYAT (mis. Surat Yaasin) memakai pembaca tersendiri: Arab + latin + arti.
if (bacaan_teks((int)$bacaan['id'])) {
    require __DIR__ . '/inc/bacaan_teks.php';
    exit;
}

$halaman = bacaan_halaman((int)$bacaan['id']);
if (!$halaman) {
    http_response_code(404);
    halaman_atas('Halaman belum siap', ['aktif' => 'bacaan']);
    ?>
    <section class="bagian">
        <div class="wadah">
            <div class="kartu keadaan-kosong">
                <div class="ikon-kosong"><?= ikon('halaman', 26) ?></div>
                <h3>Halaman bacaan belum siap</h3>
                <p>Berkas PDF sudah diunggah tetapi halaman belum selesai dikonversi.</p>
                <a class="tombol tombol-utama" href="index.php">Kembali ke Beranda</a>
            </div>
        </div>
    </section>
    <?php
    halaman_bawah();
    exit;
}

$dataHalaman = [];
foreach ($halaman as $h) {
    $dataHalaman[] = ['n' => (int)$h['nomor'], 'url' => url_tampil((string)$h['url'])];
}
$namaApp = setting('app_nama', APP_NAME);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($bacaan['judul']) ?> — <?= e($namaApp) ?></title>
<meta name="description" content="<?= e($bacaan['judul'] . ' — ' . setting('lembaga_nama')) ?>">
<meta name="theme-color" content="#062A20">
<link rel="icon" href="<?= e(logo_tampil()) ?>"<?= logo_bawaan() ? ' type="image/svg+xml"' : '' ?>>
<link rel="stylesheet" href="<?= e(aset('assets/style.css')) ?>">
</head>
<body class="pembaca-badan">
<main class="isi-utama">
<div class="pembaca">
    <header class="pembaca-atas">
        <a class="pembaca-kembali" href="index.php" title="Kembali ke beranda" aria-label="Kembali">
            <?= ikon('kembali', 19) ?>
        </a>
        <div class="pembaca-judul">
            <h1><?= e($bacaan['judul']) ?></h1>
            <small><?= e($bacaan['kategori_nama'] ?: 'Bacaan') ?> · <?= (int)$bacaan['jumlah_halaman'] ?> halaman · <?= e($namaApp) ?></small>
        </div>
        <div class="pembaca-alat">
            <button type="button" class="alat-tombol aktif" data-mode="halaman" title="Satu halaman">
                <?= ikon('halaman', 16) ?> <span>Halaman</span>
            </button>
            <button type="button" class="alat-tombol" data-mode="gulir" title="Gulir semua halaman">
                <?= ikon('gulir', 16) ?> <span>Gulir</span>
            </button>
            <span class="alat-pisah"></span>
            <button type="button" class="alat-tombol ikon-saja" id="zoomKeluar" title="Perkecil" aria-label="Perkecil"><?= ikon('zoom-out', 17) ?></button>
            <span class="zoom-teks" id="zoomTeks">100%</span>
            <button type="button" class="alat-tombol ikon-saja" id="zoomMasuk" title="Perbesar" aria-label="Perbesar"><?= ikon('zoom-in', 17) ?></button>
            <button type="button" class="alat-tombol ikon-saja" id="tombolLayar" title="Layar penuh" aria-label="Layar penuh"><?= ikon('layar', 17) ?></button>
        </div>
    </header>
    <div class="bar-kemajuan" id="barKemajuan" hidden><span id="barKemajuanIsi"></span></div>

    <div class="pembaca-panggung" id="panggung">
        <div class="pembaca-memuat"><span class="denyut"></span><span>Menyiapkan halaman…</span></div>
    </div>

    <footer class="pembaca-bawah">
        <div class="pembaca-nav">
            <button type="button" class="nav-halaman" id="tombolMundur"><?= ikon('kiri', 16) ?> Sebelumnya</button>
            <button type="button" class="nav-halaman" id="tombolMaju">Berikutnya <?= ikon('kanan', 16) ?></button>
        </div>
        <div class="pembaca-garis">
            <input type="range" class="geser-halaman" id="geserHalaman" min="1" max="<?= count($dataHalaman) ?>" value="1" aria-label="Geser halaman">
            <div class="pembaca-angka">
                <input type="text" inputmode="numeric" class="isian-halaman" id="isianHalaman" value="1" aria-label="Nomor halaman">
                <span>/ <span id="totalHalaman"><?= count($dataHalaman) ?></span></span>
            </div>
        </div>
        <p class="sr-only" aria-live="polite">Halaman <span id="angkaHalaman">1</span> dari <?= count($dataHalaman) ?></p>
    </footer>
</div>
</main>

<script type="application/json" id="dataPembaca"><?= json_encode([
    'slug'    => $bacaan['slug'],
    'judul'   => $bacaan['judul'],
    'halaman' => $dataHalaman,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>

<?php if ($lainnya): ?>
<aside class="pembaca-lain">
    <div class="wadah">
        <span class="pembaca-lain-judul">Bacaan lainnya</span>
        <div class="pembaca-lain-daftar">
            <?php foreach ($lainnya as $l): ?>
                <a href="bacaan.php?b=<?= e(urlencode($l['slug'])) ?>"><?= ikon('kitab', 15) ?> <?= e($l['judul']) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</aside>
<?php endif; ?>

<script src="<?= e(aset('assets/app.js')) ?>"></script>
</body>
</html>
