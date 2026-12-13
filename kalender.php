<?php
/**
 * Halaman KALENDER HIJRIYAH (terbuka untuk umum, tanpa login).
 *
 * Alamat: kalender.php?t=<tahun Masehi>&b=<bulan 1-12>
 *         kalender.php?hj=<tahun Hijriah>-<bulan Hijriah>  → lompat ke bulan itu
 * Tanpa parameter → bulan Masehi hari ini. Kategori "Kalender Hijriyah"
 * (kategori.php?k=kalender-hijriyah) menampilkan isi yang SAMA lewat inc/kalender.php.
 */
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/layout.php';
require_once __DIR__ . '/inc/kalender.php';

hijriyah_pastikan_kategori();
$tampil = hijriyah_permintaan_masehi();
$t = (int)$tampil['t'];
$b = (int)$tampil['b'];
$judul = 'Kalender Hijriyah ' . hijriyah_masehi_nama($b, true) . ' ' . $t;

halaman_atas($judul, ['aktif' => 'kategori']);
?>
<section class="bagian">
    <div class="wadah">
        <div class="judul-bagian">
            <div class="judul-teks">
                <span class="label-kecil">Kalender</span>
                <h2>Kalender Hijriyah Indonesia</h2>
                <p>Tanggal Masehi, tanggal Hijriah, pasaran, dan hari besar Islam menurut Kalender Hijriah Indonesia (Kementerian Agama RI).</p>
            </div>
            <a class="tombol tombol-garis tombol-kecil" href="index.php"><?= ikon('kembali', 15) ?> Beranda</a>
        </div>

        <div class="kotak-cari-pil" style="margin-bottom:24px">
            <?php foreach (kategori_list() as $k): ?>
                <a class="pil <?= $k['slug'] === HIJRIYAH_SLUG_KATEGORI ? 'aktif' : '' ?>"
                   href="kategori.php?k=<?= e(urlencode($k['slug'])) ?>">
                    <?= kategori_ikon($k, 14) ?> <?= e($k['nama']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php kalender_isi($t, $b); ?>

        <div class="kal-tautan-lain">
            <a class="tombol tombol-garis" href="kategori.php?k=<?= e(QURAN_SLUG_KATEGORI) ?>"><?= ikon('kitab', 16) ?> Al-Qur'an 114 Surah</a>
            <a class="tombol tombol-garis" href="index.php#fitur"><?= ikon('daftar', 16) ?> Semua Kategori</a>
        </div>
    </div>
</section>
<?php halaman_bawah(); ?>
