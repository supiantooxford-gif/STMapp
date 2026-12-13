<?php
/**
 * Pembaca satu surah Al-Qur'an: teks Arab berharakat, tulisan latin, dan terjemahan.
 * Daftar 114 surah ada di kategori.php?k=al-qur-an.
 */
require_once __DIR__ . '/inc/init.php';

$nomor = (int)($_GET['n'] ?? 0);
$surah = ($nomor >= 1 && $nomor <= QURAN_JUMLAH_SURAH) ? quran_surah($nomor) : null;
$namaApp = setting('app_nama', APP_NAME);
$kembali = 'kategori.php?k=' . QURAN_SLUG_KATEGORI;

if (!$surah) {
    http_response_code(404);
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surah tidak ditemukan — <?= e($namaApp) ?></title>
    <link rel="stylesheet" href="<?= e(aset('assets/style.css')) ?>">
    </head>
    <body class="teks-badan">
    <main class="isi-utama">
        <div class="teks-isi">
            <div class="kartu keadaan-kosong">
                <div class="ikon-kosong"><?= ikon('kitab', 26) ?></div>
                <h3>Surah tidak ditemukan</h3>
                <p>Al-Qur'an terdiri dari 114 surah. Silakan pilih surah dari daftar.</p>
                <a class="tombol tombol-utama" href="<?= e($kembali) ?>">Lihat 114 Surah</a>
            </div>
        </div>
    </main>
    </body>
    </html>
    <?php
    exit;
}

$ayat = quran_ayat($nomor);
$sebelum = quran_sebelum($nomor);
$sesudah = quran_sesudah($nomor);
$jumlahAyat = count($ayat);
$rincian = ['Surah ke-' . $nomor, (string)$surah['tempat_turun'], $jumlahAyat . ' ayat'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Surah <?= e($surah['nama_latin']) ?> (<?= e($surah['arti']) ?>) — <?= e($namaApp) ?></title>
<meta name="description" content="<?= e('Surah ' . $surah['nama_latin'] . ' — ' . $surah['arti'] . '. ' . $jumlahAyat . ' ayat, Arab, latin, dan terjemahan.') ?>">
<meta name="theme-color" content="#062A20">
<link rel="icon" href="<?= e(logo_tampil()) ?>"<?= logo_bawaan() ? ' type="image/svg+xml"' : '' ?>>
<link rel="stylesheet" href="<?= e(aset('assets/style.css')) ?>">
</head>
<body class="pembaca-badan teks-badan" id="teksPembaca" data-arab="3">
<main class="isi-utama">
<div class="teks-pembaca">

    <header class="pembaca-atas teks-atas">
        <a class="pembaca-kembali" href="<?= e($kembali) ?>" title="Kembali ke daftar 114 surah" aria-label="Kembali">
            <?= ikon('kembali', 19) ?>
        </a>
        <div class="pembaca-judul">
            <h1>Surah <?= e($surah['nama_latin']) ?></h1>
            <small><?= e(implode(' · ', $rincian)) ?></small>
        </div>
        <div class="pembaca-alat teks-alat">
            <div class="teks-ukuran" role="group" aria-label="Ukuran huruf Arab">
                <button type="button" class="alat-tombol ikon-saja" id="arabKecil" title="Perkecil huruf Arab" aria-label="Perkecil huruf Arab">A−</button>
                <span class="teks-ukuran-nilai" id="ukuranArab" aria-live="polite">Normal</span>
                <button type="button" class="alat-tombol ikon-saja" id="arabBesar" title="Perbesar huruf Arab" aria-label="Perbesar huruf Arab">A+</button>
            </div>
            <span class="alat-pisah" aria-hidden="true"></span>
            <button type="button" class="alat-tombol" id="tampilLatin" aria-pressed="true" title="Tampilkan / sembunyikan tulisan latin">Latin</button>
            <button type="button" class="alat-tombol" id="tampilArti" aria-pressed="true" title="Tampilkan / sembunyikan terjemahan">Arti</button>
        </div>
    </header>
    <div class="bar-kemajuan teks-kemajuan" id="barBaca" aria-hidden="true"><span id="barBacaIsi"></span></div>

    <div class="teks-isi">
        <section class="teks-kepala">
            <span class="teks-kepala-surah">Surah ke-<?= $nomor ?> dari <?= QURAN_JUMLAH_SURAH ?></span>
            <span class="teks-arab-nama" lang="ar" dir="rtl"><?= e($surah['nama']) ?></span>
            <h2><?= e($surah['nama_latin']) ?></h2>
            <p class="teks-kepala-meta"><?= e(implode(' · ', array_slice($rincian, 1))) ?></p>
            <p class="teks-kepala-arti">Artinya: <strong><?= e($surah['arti']) ?></strong></p>
            <?php if (quran_pakai_basmalah($nomor)): ?>
                <p class="teks-bismillah" lang="ar" dir="rtl"><?= e(quran_basmalah()) ?></p>
            <?php endif; ?>

            <?php if ($jumlahAyat > 1): ?>
                <details class="teks-lompat">
                    <summary><?= ikon('daftar', 15) ?> Lompat ke ayat</summary>
                    <div class="teks-lompat-angka">
                        <?php foreach ($ayat as $a): ?>
                            <a href="#ayat-<?= (int)$a['nomor'] ?>"><?= (int)$a['nomor'] ?></a>
                        <?php endforeach; ?>
                    </div>
                </details>
            <?php endif; ?>
        </section>

        <div class="teks-daftar">
            <?php foreach ($ayat as $a): ?>
                <article class="teks-ayat" id="ayat-<?= (int)$a['nomor'] ?>">
                    <div class="teks-ayat-kepala">
                        <span class="teks-nomor" aria-label="Ayat <?= (int)$a['nomor'] ?>"><?= (int)$a['nomor'] ?></span>
                        <span class="teks-latin"><?= e($a['latin']) ?></span>
                    </div>
                    <p class="teks-arab" lang="ar" dir="rtl"><?= e($a['arab']) ?></p>
                    <p class="teks-arti"><span class="teks-arti-label">Arti</span> <?= e($a['arti']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>

        <nav class="surah-nav" aria-label="Surah sebelumnya dan berikutnya">
            <?php if ($sebelum): ?>
                <a class="surah-nav-tombol" href="surah.php?n=<?= (int)$sebelum['nomor'] ?>">
                    <span class="surah-nav-arah"><?= ikon('kiri', 16) ?> Sebelumnya</span>
                    <strong><?= (int)$sebelum['nomor'] ?>. <?= e($sebelum['nama_latin']) ?></strong>
                </a>
            <?php else: ?>
                <span class="surah-nav-tombol surah-nav-mati"><span class="surah-nav-arah">Surah pertama</span></span>
            <?php endif; ?>
            <?php if ($sesudah): ?>
                <a class="surah-nav-tombol surah-nav-kanan" href="surah.php?n=<?= (int)$sesudah['nomor'] ?>">
                    <span class="surah-nav-arah">Berikutnya <?= ikon('kanan', 16) ?></span>
                    <strong><?= (int)$sesudah['nomor'] ?>. <?= e($sesudah['nama_latin']) ?></strong>
                </a>
            <?php else: ?>
                <span class="surah-nav-tombol surah-nav-kanan surah-nav-mati"><span class="surah-nav-arah">Surah terakhir</span></span>
            <?php endif; ?>
        </nav>

        <footer class="teks-kaki">
            <a class="tombol tombol-utama" href="<?= e($kembali) ?>"><?= ikon('daftar', 16) ?> Daftar 114 Surah</a>
            <button type="button" class="tombol tombol-garis" id="teksKeAtas"><?= ikon('panah', 16) ?> Ke Atas</button>
        </footer>
    </div>
</div>
</main>
<script src="<?= e(aset('assets/app.js')) ?>"></script>
</body>
</html>
