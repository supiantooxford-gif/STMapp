<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/layout.php';
require_once __DIR__ . '/inc/beranda.php';

$kategori = kategori_list();
$totalBacaan = count(bacaan_list([], 'publik'));
$totalHalaman = (int)db()->query('SELECT COALESCE(SUM(jumlah_halaman),0) FROM bacaan WHERE tampil = 1 AND selesai = 1')->fetchColumn();
$lembaga = setting('lembaga_nama', '');
$alamat = lembaga_alamat();
$wa = wa_tautan(wa_nomor(), 'Assalamu\'alaikum, saya ingin bertanya tentang bacaan di ' . setting('app_nama', APP_NAME) . '.');
$waNomor = wa_nomor();
$peta = peta_src();
$petaBuka = peta_buka_src();
$namaTempat = $lembaga !== '' ? $lembaga : setting('app_nama', APP_NAME);

beranda_atas();
?>

<section class="app-hero hero" id="beranda">
    <div class="app-hero-gambar" aria-hidden="true">
        <img src="<?= e(aset('assets/hero-masjid.svg')) ?>" alt="">
    </div>
    <div class="app-hero-isi">
        <img class="app-hero-lambang<?= logo_bawaan() ? '' : ' app-lambang-unggahan' ?>" src="<?= e(logo_tampil()) ?>" alt="" width="96" height="96">
        <h1><span>STM</span> <em>Application</em></h1>
        <span class="app-hero-sub"><?= e(setting('app_subjudul', SUBJUDUL_BAWAAN)) ?></span>
        <p class="app-hero-teks"><?= e(setting('beranda_teks', '')) ?></p>
        <a class="app-cta" href="#fitur"><?= ikon('bola', 19) ?> Akses Sekarang <?= ikon('kanan', 17) ?></a>
        <ul class="app-hero-angka">
            <li><strong><?= (int)$totalBacaan ?></strong><span>bacaan</span></li>
            <li><strong><?= number_format((int)$totalHalaman, 0, ',', '.') ?></strong><span>halaman</span></li>
            <li><strong><?= count($kategori) ?></strong><span>kategori</span></li>
        </ul>
    </div>
</section>

<section class="app-fitur" id="fitur">
    <div class="app-fitur-kepala">
        <span class="app-pil"><?= ikon('bintang', 17) ?> Fitur Utama</span>
        <span class="app-fitur-garis" aria-hidden="true"></span>
        <span class="app-fitur-moto"><?= e(setting('moto_fitur', MOTO_FITUR_BAWAAN)) ?></span>
    </div>

    <?php if (!$kategori): ?>
        <div class="keadaan-kosong">
            <div class="ikon-kosong"><?= ikon('kitab', 26) ?></div>
            <h3>Belum ada kategori</h3>
            <p>Super Admin belum menambahkan kategori bacaan.</p>
        </div>
    <?php else: ?>
        <div class="kisi-kategori app-ubin-grid">
            <?php foreach ($kategori as $i => $k): ?>
                <a class="kartu-kategori app-ubin" href="kategori.php?k=<?= e(urlencode($k['slug'])) ?>">
                    <span class="kategori-ikon ubin-<?= e(ubin_warna($i)) ?><?= kategori_ikon_unggahan($k) ? ' kategori-ikon-gambar' : '' ?>"><?= kategori_ikon($k, 26) ?></span>
                    <strong><?= e($k['nama']) ?></strong>
                    <small><?= e($k['keterangan'] ?: 'Bacaan ' . $k['nama']) ?></small>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="app-tentang" id="tentang">
    <div class="app-tentang-kartu">
        <div class="app-tentang-teks">
            <span class="app-label">Tentang Aplikasi</span>
            <h2><?= e($namaTempat) ?></h2>
            <p><?= e(setting('beranda_teks', '')) ?></p>
            <?php $butirTentang = tentang_butir(); ?>
            <?php if ($butirTentang): ?>
                <ul class="app-tentang-butir">
                    <?php foreach ($butirTentang as $butir): ?>
                        <li><?= ikon('centang', 18) ?><span><?= e($butir) ?></span></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <?php $doa = setting('footer_teks', ''); ?>
            <?php if ($doa !== ''): ?>
                <p class="app-tentang-doa"><?= e($doa) ?></p>
            <?php endif; ?>
        </div>
        <div class="app-tentang-sisi">
            <?php if ($peta !== ''): ?>
                <div class="app-peta">
                    <iframe src="<?= e($peta) ?>" title="Peta lokasi <?= e($namaTempat) ?>" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            <?php endif; ?>
            <?php if ($alamat !== '' || $wa !== ''): ?>
                <div class="app-kontak">
                    <h3>Alamat &amp; Kontak</h3>
                    <ul>
                        <?php if ($alamat !== ''): ?>
                            <li><?= ikon('masjid', 18) ?><span><small>Alamat</small><strong><?= e($alamat) ?></strong></span></li>
                        <?php endif; ?>
                        <?php if ($wa !== ''): ?>
                            <li><?= ikon('tanya', 18) ?><span><small>Nomor WhatsApp</small><a href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= e($waNomor) ?></a></span></li>
                        <?php endif; ?>
                    </ul>
                    <?php if ($wa !== ''): ?>
                        <a class="tombol tombol-emas" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= ikon('tanya', 17) ?> Hubungi Pengelola</a>
                    <?php endif; ?>
                    <?php if ($petaBuka !== ''): ?>
                        <a class="app-kontak-peta" href="<?= e($petaBuka) ?>" target="_blank" rel="noopener"><?= ikon('panah', 15) ?> Buka di Google Maps</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="app-pita">
    <div class="app-pita-butir">
        <span><?= ikon('centang', 22) ?><span><strong>Mudah Diakses</strong><small>Kapan Saja &amp; Di Mana Saja</small></span></span>
        <span><?= ikon('tameng', 22) ?><span><strong>Akurat &amp; Terpercaya</strong><small>Sumber bacaan yang jelas</small></span></span>
        <span><?= ikon('kilat', 22) ?><span><strong>Ringan &amp; Cepat</strong><small>Halaman langsung terbuka</small></span></span>
        <span><?= ikon('grup', 22) ?><span><strong>Untuk Semua Jamaah</strong><small>Tanpa perlu membuat akun</small></span></span>
    </div>
    <div class="app-pita-cta">
        <span class="app-pita-tangan"><?= ikon('tunjuk', 30) ?></span>
        <p>Mari manfaatkan<br><strong>STM Application</strong><br>untuk meraih keberkahan!</p>
    </div>
</section>

<?php beranda_bawah(); ?>
