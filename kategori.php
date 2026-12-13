<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/layout.php';

hijriyah_pastikan_kategori();
surat_pilihan_pastikan_terisi();
$slug = trim((string)($_GET['k'] ?? ''));
$kategori = $slug !== '' ? kategori_by_slug($slug) : null;
$alquran = $kategori && (string)$kategori['slug'] === QURAN_SLUG_KATEGORI;
$hijriyah = $kategori && (string)$kategori['slug'] === HIJRIYAH_SLUG_KATEGORI;
$daftar = ($kategori && !$alquran && !$hijriyah) ? bacaan_list(['kategori' => $kategori['slug']], 'publik') : [];
$semuaKategori = kategori_list();
$cariSurah = $alquran ? trim((string)($_GET['cari'] ?? '')) : '';
$semuaSurah = $alquran ? quran_semua_surah() : [];
$surahTampil = $alquran ? quran_saring($semuaSurah, $cariSurah) : [];
if ($hijriyah) {
    require_once __DIR__ . '/inc/kalender.php';
    // Navigasi bulan tetap di halaman kategori ini (bukan pindah ke kalender.php).
    $GLOBALS['kalender_dasar'] = 'kategori.php?k=' . HIJRIYAH_SLUG_KATEGORI;
    $tampilKalender = hijriyah_permintaan_masehi();
}

halaman_atas($kategori ? $kategori['nama'] : 'Kategori', ['aktif' => 'kategori']);
?>
<section class="bagian">
    <div class="wadah">
        <?php if (!$kategori): ?>
            <div class="kartu keadaan-kosong">
                <div class="ikon-kosong"><?= ikon('kitab', 26) ?></div>
                <h3>Kategori tidak ditemukan</h3>
                <p>Kategori yang Anda buka tidak tersedia.</p>
                <a class="tombol tombol-utama" href="index.php#fitur">Lihat semua kategori</a>
            </div>
        <?php else: ?>
            <div class="judul-bagian">
                <div class="judul-teks">
                    <span class="label-kecil"><?= $hijriyah ? 'Kalender' : 'Kategori Bacaan' ?></span>
                    <h2><?= e($kategori['nama']) ?></h2>
                    <p><?= $hijriyah
                        ? 'Kalender bulanan berisi tanggal Masehi, tanggal Hijriah, pasaran, dan hari besar Islam menurut Kalender Hijriah Indonesia (Kementerian Agama RI).'
                        : e($kategori['keterangan'] ?: 'Kumpulan bacaan ' . $kategori['nama'] . '.') ?></p>
                </div>
                <a class="tombol tombol-garis tombol-kecil" href="index.php"><?= ikon('kembali', 15) ?> Beranda</a>
            </div>

            <div class="kotak-cari-pil" style="margin-bottom:24px">
                <?php foreach ($semuaKategori as $k): ?>
                    <a class="pil <?= $k['slug'] === $kategori['slug'] ? 'aktif' : '' ?>" href="kategori.php?k=<?= e(urlencode($k['slug'])) ?>">
                        <?= kategori_ikon($k, 14) ?> <?= e($k['nama']) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <?php if ($alquran): ?>
                <div class="surah-kepala">
                    <div class="surah-kepala-isi">
                        <span class="surah-kepala-arab" lang="ar" dir="rtl">القرآن الكريم</span>
                        <p class="surah-kepala-meta"><?= e(quran_ringkas_teks()) ?></p>
                    </div>
                    <form class="kotak-cari surah-cari" method="get" action="kategori.php">
                        <input type="hidden" name="k" value="<?= e(QURAN_SLUG_KATEGORI) ?>">
                        <input class="isian" type="search" name="cari" value="<?= e($cariSurah) ?>"
                               placeholder="Cari surah: nama, arti, atau nomor…" aria-label="Cari surah">
                        <button class="tombol tombol-utama" type="submit"><?= ikon('cari', 17) ?> Cari</button>
                    </form>
                </div>

                <div class="surah-ringkas" role="status">
                    <span><?= ikon('kitab', 15) ?> <?= count($surahTampil) ?> surah<?= $cariSurah !== '' ? ' cocok dengan “' . e($cariSurah) . '”' : ' ditampilkan' ?></span>
                    <?php if ($cariSurah !== ''): ?>
                        <a class="surah-ringkas-hapus" href="kategori.php?k=<?= e(QURAN_SLUG_KATEGORI) ?>"><?= ikon('tutup', 13) ?> Hapus pencarian</a>
                    <?php endif; ?>
                </div>

                <?php if (!$surahTampil): ?>
                    <div class="kartu keadaan-kosong">
                        <div class="ikon-kosong"><?= ikon('cari', 26) ?></div>
                        <h3>Surah tidak ditemukan</h3>
                        <p>Tidak ada surah yang cocok dengan “<?= e($cariSurah) ?>”. Coba kata lain atau nomor surah.</p>
                        <a class="tombol tombol-garis" href="kategori.php?k=<?= e(QURAN_SLUG_KATEGORI) ?>"><?= ikon('daftar', 16) ?> Lihat 114 surah</a>
                    </div>
                <?php else: ?>
                    <div class="kisi-surah">
                        <?php foreach ($surahTampil as $s): ?>
                            <a class="surah-kartu" href="surah.php?n=<?= (int)$s['nomor'] ?>">
                                <span class="surah-nomor" aria-hidden="true"><?= (int)$s['nomor'] ?></span>
                                <span class="surah-nama" lang="ar" dir="rtl"><?= e($s['nama']) ?></span>
                                <span class="surah-latin"><?= e($s['nama_latin']) ?></span>
                                <span class="surah-arti"><?= e($s['arti']) ?></span>
                                <span class="surah-meta"><?= (int)$s['jumlah_ayat'] ?> ayat · <?= e($s['tempat_turun']) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php elseif ($hijriyah): ?>
                <?php kalender_isi((int)$tampilKalender['t'], (int)$tampilKalender['b']); ?>
            <?php elseif (!$daftar): ?>
                <?php /* Permintaan pemilik v1.11.0: fitur (kategori) yang belum ada isinya ditulis
                         "Masih dalam tahap pengembangan" — bukan "belum diunggah". */ ?>
                <div class="kartu keadaan-kosong keadaan-tahap" id="kategoriTahap">
                    <div class="ikon-kosong<?= kategori_ikon_unggahan($kategori) ? ' ikon-kosong-gambar' : '' ?>"><?= kategori_ikon($kategori, 26) ?></div>
                    <h3>Masih dalam tahap pengembangan</h3>
                    <p>Bacaan <?= e($kategori['nama']) ?> sedang disiapkan dan belum dapat dibuka.
                        Silakan kembali lagi nanti.</p>
                    <a class="tombol tombol-garis" href="index.php#fitur"><?= ikon('daftar', 16) ?> Telusuri Kategori Lain</a>
                </div>
            <?php else: ?>
                <div class="kisi-bacaan">
                    <?php foreach ($daftar as $b): ?>
                        <?php /* Skema v15: bacaan `tahap` = judul sudah disiapkan, isinya belum ada. */ ?>
                        <?php $tahap = bacaan_tahap($b); ?>
                        <a class="kartu-bacaan<?= $tahap ? ' kartu-bacaan-tahap' : '' ?>" href="bacaan.php?b=<?= e(urlencode($b['slug'])) ?>">
                            <div class="bacaan-sampul">
                                <span class="bacaan-lencana"><?= e($kategori['nama']) ?></span>
                                <?php if (!empty($b['sampul'])): ?>
                                    <img src="<?= e($b['sampul']) ?>" alt="Sampul <?= e($b['judul']) ?>" loading="lazy">
                                <?php elseif (!empty($b['jumlah_ayat'])): ?>
                                    <span class="sampul-teks">
                                        <span class="sampul-teks-bismillah" lang="ar" dir="rtl">بِسْمِ اللّٰهِ</span>
                                        <span class="sampul-teks-judul"><?= e($b['judul']) ?></span>
                                    </span>
                                <?php else: ?>
                                    <span class="sampul-kosong"><?= ikon('kitab', 30) ?> STM App</span>
                                <?php endif; ?>
                            </div>
                            <div class="bacaan-isi">
                                <h3><?= e($b['judul']) ?></h3>
                                <p><?= e($b['keterangan'] !== '' ? $b['keterangan'] : 'Bacaan ' . $b['judul'] . '.') ?></p>
                                <div class="bacaan-meta">
                                    <?php if ($tahap): ?>
                                        <span class="bacaan-tahap"><?= ikon('info', 14) ?> Tahap pengembangan</span>
                                    <?php elseif (!empty($b['jumlah_ayat'])): ?>
                                        <span><?= ikon('kitab', 14) ?> <?= (int)$b['jumlah_ayat'] ?> <?= e(bacaan_sebutan((int)$b['id'])) ?></span>
                                    <?php else: ?>
                                        <span><?= ikon('halaman', 14) ?> <?= (int)$b['jumlah_halaman'] ?> halaman</span>
                                    <?php endif; ?>
                                </div>
                                <span class="bacaan-buka"><?= $tahap ? 'Lihat Keterangan' : 'Buka Bacaan' ?> <?= ikon('panah', 16) ?></span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
<?php halaman_bawah(); ?>
