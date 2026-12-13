<?php
/**
 * Pembaca bacaan TEKS PER AYAT (mis. Surat Yaasin): teks Arab berharakat,
 * tulisan latin, dan terjemahan. Dimuat dari bacaan.php bila bacaan punya ayat.
 *
 * Variabel yang diharapkan sudah ada: $bacaan (baris bacaan + kategori_* ), $lainnya.
 */
$ayat = ayat_list((int)$bacaan['id']);
$totalAyat = count($ayat);

// Bacaan bisa berupa SURAT (Surat Yaasin, tujuh surah pada kategori Surat Pilihan: satu
// baris = satu ayat), RANGKAIAN BAGIAN berjudul, atau KELOMPOK DOA (inc/doa.php).
$sebutan = bacaan_sebutan((int)$bacaan['id']);

// Kelompok doa: basmalah tidak dicetak sebagai pembuka halaman (tiap doa sudah membawa
// lafaznya sendiri) dan sumber/catatan tiap doa ikut ditampilkan.
$kategoriSlug = (string)($bacaan['kategori_slug'] ?? '');
$slugDoa = defined('DOA_KATEGORI') ? [DOA_KATEGORI, DOA_KATEGORI_CADANGAN] : ['doa', 'doa-dzikir'];
$halamanDoa = in_array($kategoriSlug, $slugDoa, true);

// Keterangan surat (nomor, nama Arab, arti, tempat turun) — dipakai Surat Yaasin dan
// seluruh surah pada kategori Surat Pilihan (inc/surat_pilihan.php).
$surat = null;
if ((string)$bacaan['slug'] === 'surat-yaasin' && is_file(__DIR__ . '/data_yaasin.php')) {
    require_once __DIR__ . '/data_yaasin.php';
    $surat = YAASIN_SURAT;
} else {
    $info = surat_pilihan_info((string)$bacaan['slug']);
    if ($info !== null) {
        $surat = [
            'nomor'        => (int)$info['nomor'],
            'nama'         => (string)$info['nama'],
            'tempat_turun' => (string)$info['tempat_turun'],
            'basmalah'     => quran_pakai_basmalah((int)$info['nomor']) ? quran_basmalah() : '',
        ];
    }
}
$basmalah = ($surat && !$halamanDoa) ? (string)($surat['basmalah'] ?? '') : ($halamanDoa ? '' : quran_basmalah());

$namaApp = setting('app_nama', APP_NAME);
$kembali = 'kategori.php?k=' . urlencode((string)($bacaan['kategori_slug'] ?: 'surat-yaasin'));
$metaKecil = [];
if ($surat) {
    $metaKecil[] = 'Surat ke-' . (int)$surat['nomor'];
}
$metaKecil[] = $totalAyat . ' ' . $sebutan;
$metaKecil[] = 'Arab, latin & terjemahan';
$judulKecil = implode(' · ', $metaKecil);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($bacaan['judul']) ?> — <?= e($namaApp) ?></title>
<meta name="description" content="<?= e($bacaan['judul'] . ' — ' . ($surat ? 'Arab, latin, dan terjemahan. ' : '') . setting('lembaga_nama')) ?>">
<meta name="theme-color" content="#062A20">
<link rel="icon" href="<?= e(logo_tampil()) ?>"<?= logo_bawaan() ? ' type="image/svg+xml"' : '' ?>>
<link rel="stylesheet" href="<?= e(aset('assets/style.css')) ?>">
</head>
<body class="pembaca-badan teks-badan" id="teksPembaca" data-arab="3">
<main class="isi-utama">
<div class="teks-pembaca">

    <header class="pembaca-atas teks-atas">
        <a class="pembaca-kembali" href="<?= e($kembali) ?>" title="Kembali ke daftar bacaan" aria-label="Kembali">
            <?= ikon('kembali', 19) ?>
        </a>
        <div class="pembaca-judul">
            <h1><?= e($bacaan['judul']) ?></h1>
            <small><?= e($judulKecil) ?></small>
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
            <?php if ($surat): ?>
                <span class="teks-arab-nama" lang="ar" dir="rtl"><?= e($surat['nama']) ?></span>
            <?php endif; ?>
            <h2><?= e($bacaan['judul']) ?></h2>
            <p class="teks-kepala-meta">
                <?php $rincian = []; ?>
                <?php if ($surat): ?>
                    <?php $rincian[] = 'Surat ke-' . (int)$surat['nomor']; ?>
                    <?php $rincian[] = (string)$surat['tempat_turun']; ?>
                <?php endif; ?>
                <?php $rincian[] = $totalAyat . ' ' . $sebutan; ?>
                <?= e(implode(' · ', $rincian)) ?>
            </p>
            <?php if (!empty($bacaan['keterangan'])): ?>
                <p class="teks-kepala-ket"><?= e($bacaan['keterangan']) ?></p>
            <?php endif; ?>
            <?php if (trim($basmalah) !== ''): ?>
                <p class="teks-bismillah" lang="ar" dir="rtl"><?= e($basmalah) ?></p>
            <?php endif; ?>

            <?php if ($totalAyat > 0): ?>
                <details class="teks-lompat">
                    <summary><?= ikon('daftar', 15) ?> Lompat ke <?= e($sebutan) ?></summary>
                    <?php if ($halamanDoa): ?>
                        <div class="teks-lompat-daftar">
                            <?php foreach ($ayat as $a): ?>
                                <a href="#ayat-<?= (int)$a['nomor'] ?>">
                                    <span class="teks-lompat-nomor"><?= (int)$a['nomor'] ?></span>
                                    <span><?= e($a['judul']) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="teks-lompat-angka">
                            <?php foreach ($ayat as $a): ?>
                                <a href="#ayat-<?= (int)$a['nomor'] ?>"
                                   title="<?= e($a['judul'] !== '' ? $a['judul'] : 'Ayat ' . (int)$a['nomor']) ?>"><?= (int)$a['nomor'] ?></a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </details>
            <?php endif; ?>
        </section>

        <div class="teks-daftar">
            <?php foreach ($ayat as $a): ?>
                <article class="teks-ayat<?= trim((string)($a['judul'] ?? '')) !== '' ? ' teks-bagian' : '' ?>" id="ayat-<?= (int)$a['nomor'] ?>">
                    <?php if (trim((string)($a['judul'] ?? '')) !== ''): ?>
                        <h3 class="teks-bagian-judul">
                            <span class="teks-nomor"><?= (int)$a['nomor'] ?></span>
                            <?= e($a['judul']) ?>
                        </h3>
                        <span class="teks-latin"><?= nl2br(e($a['latin'])) ?></span>
                    <?php else: ?>
                        <div class="teks-ayat-kepala">
                            <span class="teks-nomor" aria-label="Ayat <?= (int)$a['nomor'] ?>"><?= (int)$a['nomor'] ?></span>
                            <span class="teks-latin"><?= e($a['latin']) ?></span>
                        </div>
                    <?php endif; ?>
                    <p class="teks-arab" lang="ar" dir="rtl"><?= nl2br(e($a['arab'])) ?></p>
                    <p class="teks-arti"><span class="teks-arti-label">Arti</span> <?= nl2br(e($a['arti'])) ?></p>
                    <?php if (trim((string)($a['sumber'] ?? '')) !== ''): ?>
                        <p class="teks-sumber"><span class="teks-sumber-label">Sumber</span> <?= e($a['sumber']) ?></p>
                    <?php endif; ?>
                    <?php if (trim((string)($a['catatan'] ?? '')) !== ''): ?>
                        <p class="teks-catatan"><?= e($a['catatan']) ?></p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>

        <footer class="teks-kaki">
            <a class="tombol tombol-utama" href="<?= e($kembali) ?>"><?= ikon('kembali', 16) ?> Kembali ke Daftar Bacaan</a>
            <button type="button" class="tombol tombol-garis" id="teksKeAtas"><?= ikon('panah', 16) ?> Ke Atas</button>
        </footer>

        <?php if ($lainnya): ?>
            <aside class="teks-lain">
                <span class="teks-lain-judul">Bacaan lainnya</span>
                <div class="teks-lain-daftar">
                    <?php foreach ($lainnya as $l): ?>
                        <a href="bacaan.php?b=<?= e(urlencode($l['slug'])) ?>"><?= ikon('kitab', 15) ?> <?= e($l['judul']) ?></a>
                    <?php endforeach; ?>
                </div>
            </aside>
        <?php endif; ?>
    </div>
</div>
</main>
<script src="<?= e(aset('assets/app.js')) ?>"></script>
</body>
</html>
