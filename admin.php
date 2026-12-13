<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/admin_layout.php';
require_login();

/* ------------------------------------------------------------------ Aksi POST */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $aksi = (string)($_POST['aksi'] ?? '');
    $id = (int)($_POST['id'] ?? 0);
    $b = $id > 0 ? bacaan_by_id($id) : null;

    if (!$b) {
        flash('Bacaan tidak ditemukan.', 'gagal');
        redirect('admin.php');
    }

    if ($aksi === 'hapus') {
        $halaman = bacaan_halaman((int)$b['id']);
        db()->prepare('DELETE FROM halaman WHERE bacaan_id = ?')->execute([(int)$b['id']]);
        db()->prepare('DELETE FROM bacaan WHERE id = ?')->execute([(int)$b['id']]);
        pdf_bersihkan_sementara((int)$b['id']);
        // Hapus salinan lokal (bila dipakai) supaya tidak menumpuk.
        foreach ($halaman as $h) {
            media_hapus_lokal((string)$h['url']);
        }
        media_hapus_lokal((string)$b['pdf_url']);
        catat_admin('hapus-bacaan', $b['judul']);
        flash('Bacaan “' . $b['judul'] . '” beserta halamannya dihapus.');
        redirect('admin.php');
    }

    if ($aksi === 'tampil') {
        $baru = (int)$b['tampil'] === 1 ? 0 : 1;
        db()->prepare('UPDATE bacaan SET tampil = ? WHERE id = ?')->execute([$baru, (int)$b['id']]);
        catat_admin('tampil-bacaan', $b['judul'] . ' → ' . ($baru ? 'tampil' : 'disembunyikan'));
        flash($baru ? 'Bacaan ditampilkan di halaman publik.' : 'Bacaan disembunyikan dari halaman publik.', 'info');
        redirect('admin.php');
    }

    flash('Aksi tidak dikenal.', 'gagal');
    redirect('admin.php');
}

/* ------------------------------------------------------------------ Data */
$daftar = bacaan_list([], 'admin');
$kategori = kategori_list(false);
$stat = [
    'bacaan'    => (int)db()->query('SELECT COUNT(*) FROM bacaan')->fetchColumn(),
    'siap'      => (int)db()->query('SELECT COUNT(*) FROM bacaan WHERE selesai = 1')->fetchColumn(),
    'halaman'   => (int)db()->query('SELECT COALESCE(SUM(halaman_siap),0) FROM bacaan')->fetchColumn(),
    'dibaca'    => (int)db()->query('SELECT COALESCE(SUM(dibaca),0) FROM bacaan')->fetchColumn(),
    'kategori'  => count($kategori),
    'tahap'     => (int)db()->query('SELECT COUNT(*) FROM bacaan WHERE tahap = 1')->fetchColumn(),
];
$perluProses = array_values(array_filter($daftar, fn($b) => (int)$b['selesai'] !== 1 && (int)$b['jumlah_halaman'] > 0));

admin_atas('Dasbor', 'Ringkasan dan daftar bacaan ' . setting('app_nama', APP_NAME), 'dasbor',
    '<a class="tombol tombol-utama tombol-kecil" href="admin_bacaan.php">' . ikon('unggah', 16) . ' Tambah Bacaan</a>');
?>
<?= flash_tampil() ?>
<?= admin_peringatan_sandi() ?>

<?php if (!pdf_siap()): ?>
    <div class="alert alert-gagal">
        Server belum menyediakan <strong>pdftoppm</strong> (poppler-utils), sehingga PDF tidak dapat diubah menjadi halaman gambar.
        Hubungi pengelola server.
    </div>
<?php endif; ?>

<div class="kisi-statistik">
    <div class="statistik"><span>Total Bacaan</span><strong><?= $stat['bacaan'] ?></strong><small><?= $stat['siap'] ?> siap dibaca<?= $stat['tahap'] > 0 ? ' · ' . $stat['tahap'] . ' tahap pengembangan' : '' ?></small></div>
    <div class="statistik"><span>Halaman</span><strong><?= number_format($stat['halaman'], 0, ',', '.') ?></strong><small>halaman gambar</small></div>
    <div class="statistik"><span>Kategori</span><strong><?= $stat['kategori'] ?></strong><small>kelompok bacaan</small></div>
    <div class="statistik"><span>Dibaca</span><strong><?= number_format($stat['dibaca'], 0, ',', '.') ?></strong><small>kali dibuka pengunjung</small></div>
</div>

<?php if ($perluProses): ?>
    <div class="kartu">
        <div class="kartu-judul">
            <div>
                <h2>Proses halaman tertunda</h2>
                <p>Bacaan berikut PDF-nya sudah diunggah tetapi belum selesai diubah menjadi halaman gambar.</p>
            </div>
        </div>
        <div class="tabel-wadah">
            <table class="tabel">
                <thead><tr><th>Bacaan</th><th>Kemajuan</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($perluProses as $p): ?>
                    <?php $persen = (int)$p['jumlah_halaman'] > 0 ? ((int)$p['halaman_siap'] / (int)$p['jumlah_halaman']) * 100 : 0; ?>
                    <tr>
                        <td><strong><?= e($p['judul']) ?></strong><br><small style="color:var(--tinta-3)"><?= (int)$p['jumlah_halaman'] ?> halaman</small></td>
                        <td style="min-width:180px">
                            <div class="bilah-kemajuan"><span style="width:<?= number_format($persen, 1, '.', '') ?>%"></span></div>
                            <small style="color:var(--tinta-3)"><?= (int)$p['halaman_siap'] ?> / <?= (int)$p['jumlah_halaman'] ?> selesai</small>
                        </td>
                        <td><a class="tombol tombol-emas tombol-kecil" href="admin_bacaan.php?id=<?= (int)$p['id'] ?>&amp;proses=1">Lanjutkan</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<div class="kartu">
    <div class="kartu-judul">
        <div>
            <h2>Daftar Bacaan</h2>
            <p>Urutkan, ubah, sembunyikan, atau hapus bacaan.</p>
        </div>
        <div class="kartu-aksi">
            <a class="tombol tombol-garis tombol-kecil" href="index.php" target="_blank" rel="noopener"><?= ikon('layar', 15) ?> Lihat Publik</a>
        </div>
    </div>

    <?php if (!$daftar): ?>
        <div class="keadaan-kosong">
            <div class="ikon-kosong"><?= ikon('unggah', 26) ?></div>
            <h3>Belum ada bacaan</h3>
            <p>Unggah berkas PDF bacaan pertama (mis. Yaasin atau Tahlil). Aplikasi akan mengubahnya menjadi halaman gambar yang mudah dibaca.</p>
            <a class="tombol tombol-utama" href="admin_bacaan.php"><?= ikon('unggah', 17) ?> Tambah Bacaan</a>
        </div>
        <div class="rincian" style="margin-top:22px">
            <div><span>Langkah 1</span><strong>Siapkan berkas PDF bacaan (maks <?= e(rupiah_ukuran(UNGGAH_PDF_MAKS)) ?>)</strong></div>
            <div><span>Langkah 2</span><strong>Menu Tambah Bacaan → isi judul &amp; kategori → pilih PDF</strong></div>
            <div><span>Langkah 3</span><strong>Halaman diproses otomatis menjadi gambar</strong></div>
            <div><span>Langkah 4</span><strong>Bacaan langsung dapat dibuka pembaca</strong></div>
        </div>
    <?php else: ?>
        <div class="tabel-wadah">
            <table class="tabel">
                <thead>
                <tr>
                    <th style="width:52px">No</th>
                    <th>Judul Bacaan</th>
                    <th>Kategori</th>
                    <th style="width:110px">Halaman</th>
                    <th style="width:130px">Status</th>
                    <th style="width:100px">Dibaca</th>
                    <th style="width:250px">Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($daftar as $i => $b): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <strong><?= e($b['judul']) ?></strong>
                            <br><small style="color:var(--tinta-3)">/<?= e($b['slug']) ?> · diubah <?= e(tanggal_id($b['diubah'] ?: $b['dibuat'])) ?></small>
                        </td>
                        <td><?= e($b['kategori_nama'] ?: '-') ?></td>
                        <td>
                            <?php if (!empty($b['jumlah_ayat'])): ?>
                                <?= (int)$b['jumlah_ayat'] ?> <small style="color:var(--tinta-3)"><?= e(bacaan_sebutan((int)$b['id'])) ?></small>
                            <?php else: ?>
                                <?= (int)$b['jumlah_halaman'] ?> <small style="color:var(--tinta-3)">hal.</small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (bacaan_tahap($b)): ?>
                                <?php /* skema v15: judul disiapkan, isi belum ada */ ?>
                                <span class="pil-status pil-proses">Tahap pengembangan</span>
                            <?php elseif ((int)$b['selesai'] === 1 && (int)$b['tampil'] === 1): ?>
                                <span class="pil-status pil-siap">Tampil</span>
                            <?php elseif ((int)$b['selesai'] === 1): ?>
                                <span class="pil-status pil-draf">Disembunyikan</span>
                            <?php else: ?>
                                <span class="pil-status pil-proses">Diproses <?= (int)$b['halaman_siap'] ?>/<?= (int)$b['jumlah_halaman'] ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?= number_format((int)$b['dibaca'], 0, ',', '.') ?></td>
                        <td>
                            <div class="sel-aksi">
                                <a class="tombol tombol-garis tombol-kecil" href="admin_bacaan.php?id=<?= (int)$b['id'] ?><?= (int)$b['selesai'] !== 1 ? '&proses=1' : '' ?>"><?= (int)$b['selesai'] !== 1 ? 'Proses' : 'Ubah' ?></a>
                                <?php if ((int)$b['selesai'] === 1 && !bacaan_tahap($b)): ?>
                                    <a class="tombol tombol-garis tombol-kecil" href="bacaan.php?b=<?= e(urlencode($b['slug'])) ?>" target="_blank" rel="noopener">Buka</a>
                                <?php endif; ?>
                                <form method="post" action="admin.php" class="row-form" style="display:inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                                    <input type="hidden" name="aksi" value="tampil">
                                    <button class="tombol tombol-garis tombol-kecil" type="submit"><?= (int)$b['tampil'] === 1 ? 'Sembunyikan' : 'Tampilkan' ?></button>
                                </form>
                                <form method="post" action="admin.php" class="row-form" style="display:inline"
                                      data-confirm="Hapus bacaan “<?= e($b['judul']) ?>” beserta seluruh halamannya? Tindakan ini tidak dapat dibatalkan.">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <button class="tombol tombol-putus tombol-kecil" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php admin_bawah(); ?>
