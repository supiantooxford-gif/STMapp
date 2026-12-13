<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/layout.php';

$saring = bacaan_saring();
$kategori = kategori_list();
$adaSaring = $saring['search'] !== '' || $saring['kategori'] !== '';
$hasil = $adaSaring ? bacaan_list($saring, 'publik') : [];

halaman_atas('Cari Bacaan', ['aktif' => 'cari']);
?>
<section class="bagian">
    <div class="wadah">
        <div class="judul-bagian">
            <div class="judul-teks">
                <span class="label-kecil">Pencarian</span>
                <h2>Cari Bacaan</h2>
                <p>Ketik judul atau kata pada keterangan bacaan.</p>
            </div>
        </div>

        <form class="kartu" method="get" action="cari.php">
            <div class="kotak-cari">
                <input class="isian" type="search" name="cari" value="<?= e($saring['search']) ?>"
                       placeholder="Mis. Yaasin, Tahlil, doa arwah, Istighosah…" aria-label="Kata kunci" autofocus>
                <select class="isian" name="kategori" aria-label="Kategori" style="flex:0 1 220px">
                    <option value="">Semua kategori</option>
                    <?php foreach ($kategori as $k): ?>
                        <option value="<?= e($k['slug']) ?>" <?= $saring['kategori'] === $k['slug'] ? 'selected' : '' ?>><?= e($k['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="tombol tombol-utama" type="submit"><?= ikon('cari', 17) ?> Cari</button>
            </div>
            <div class="kotak-cari-pil">
                <?php foreach ($kategori as $k): ?>
                    <a class="pil <?= $saring['kategori'] === $k['slug'] ? 'aktif' : '' ?>"
                       href="cari.php?cari=<?= e(urlencode($saring['search'])) ?>&amp;kategori=<?= e(urlencode($k['slug'])) ?>">
                        <?= kategori_ikon($k, 14) ?> <?= e($k['nama']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </form>

        <div style="margin-top:26px">
            <?php if (!$adaSaring): ?>
                <div class="kartu keadaan-kosong">
                    <div class="ikon-kosong"><?= ikon('cari', 26) ?></div>
                    <h3>Mulai mencari</h3>
                    <p>Masukkan kata kunci pada kotak di atas untuk menemukan bacaan.</p>
                </div>
            <?php elseif (!$hasil): ?>
                <div class="kartu keadaan-kosong">
                    <div class="ikon-kosong"><?= ikon('cari', 26) ?></div>
                    <h3>Tidak ada hasil</h3>
                    <p>Tidak ditemukan bacaan yang cocok dengan pencarian Anda.</p>
                    <a class="tombol tombol-garis" href="cari.php">Cari kata lain</a>
                </div>
            <?php else: ?>
                <div class="judul-bagian">
                    <div class="judul-teks">
                        <h3 style="margin:0"><?= count($hasil) ?> bacaan ditemukan</h3>
                    </div>
                </div>
                <div class="kisi-bacaan">
                    <?php foreach ($hasil as $b): ?>
                        <?php $tahap = bacaan_tahap($b); ?>
                        <a class="kartu-bacaan<?= $tahap ? ' kartu-bacaan-tahap' : '' ?>" href="bacaan.php?b=<?= e(urlencode($b['slug'])) ?>">
                            <div class="bacaan-sampul">
                                <span class="bacaan-lencana"><?= e($b['kategori_nama'] ?: 'Bacaan') ?></span>
                                <?php if (!empty($b['sampul'])): ?>
                                    <img src="<?= e($b['sampul']) ?>" alt="Sampul <?= e($b['judul']) ?>" loading="lazy">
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
        </div>
    </div>
</section>
<?php halaman_bawah(); ?>
