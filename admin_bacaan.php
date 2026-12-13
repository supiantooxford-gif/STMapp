<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/admin_layout.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$bacaan = $id > 0 ? bacaan_by_id($id) : null;
$galat = '';
$nilai = [
    'judul'       => $bacaan['judul'] ?? '',
    'kategori_id' => (int)($bacaan['kategori_id'] ?? 0),
    'keterangan'  => $bacaan['keterangan'] ?? '',
    'urutan'      => (int)($bacaan['urutan'] ?? 0),
    'tampil'      => (int)($bacaan['tampil'] ?? 1),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $nilai['judul'] = trim((string)($_POST['judul'] ?? ''));
    $nilai['kategori_id'] = (int)($_POST['kategori_id'] ?? 0);
    $nilai['keterangan'] = trim((string)($_POST['keterangan'] ?? ''));
    $nilai['urutan'] = (int)($_POST['urutan'] ?? 0);
    $nilai['tampil'] = isset($_POST['tampil']) ? 1 : 0;

    if ($nilai['judul'] === '' || panjang_teks($nilai['judul']) < 2) {
        $galat = 'Judul bacaan wajib diisi minimal 2 huruf.';
    }
    if ($galat === '' && $nilai['kategori_id'] > 0 && !kategori_by_id($nilai['kategori_id'])) {
        $galat = 'Kategori yang dipilih tidak ditemukan.';
    }

    $unggah = $_FILES['pdf'] ?? null;
    $adaUnggah = $unggah && ($unggah['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    $teksBacaan = $bacaan ? (int)($bacaan['jumlah_ayat'] ?? 0) : 0;

    if ($galat === '' && $adaUnggah && $teksBacaan > 0) {
        $galat = 'Bacaan ini berisi teks (Arab, latin, terjemahan) sehingga tidak memakai berkas PDF.';
    }

    if ($galat === '' && $adaUnggah) {
        if ((int)$unggah['error'] !== UPLOAD_ERR_OK) {
            $galat = 'Berkas gagal diunggah (kode ' . (int)$unggah['error'] . ').';
        } elseif ((int)$unggah['size'] > UNGGAH_PDF_MAKS) {
            $galat = 'Ukuran PDF melebihi batas ' . rupiah_ukuran(UNGGAH_PDF_MAKS) . '.';
        } elseif (!is_uploaded_file($unggah['tmp_name'])) {
            $galat = 'Berkas unggahan tidak sah.';
        } elseif (!pdf_validasi($unggah['tmp_name'])) {
            $galat = 'Berkas yang dipilih bukan PDF yang sah.';
        }
    }

    if ($galat === '') {
        $sekarang = date('Y-m-d H:i:s');
        $pdfTersimpan = null;

        if (!$bacaan) {
            $slug = slug_unik($nilai['judul'], 'bacaan');
            $st = db()->prepare('INSERT INTO bacaan (kategori_id, judul, slug, keterangan, urutan, tampil, dibuat, diubah)
                                 VALUES (?,?,?,?,?,?,?,?)');
            $st->execute([$nilai['kategori_id'], $nilai['judul'], $slug, $nilai['keterangan'],
                          $nilai['urutan'], $nilai['tampil'], $sekarang, $sekarang]);
            $id = (int)db()->lastInsertId();
            $bacaan = bacaan_by_id($id);
        } else {
            $st = db()->prepare('UPDATE bacaan SET kategori_id = ?, judul = ?, keterangan = ?, urutan = ?, tampil = ?, diubah = ? WHERE id = ?');
            $st->execute([$nilai['kategori_id'], $nilai['judul'], $nilai['keterangan'], $nilai['urutan'],
                          $nilai['tampil'], $sekarang, $id]);
        }

        if ($adaUnggah) {
            if (!is_dir(PDF_DIR)) {
                @mkdir(PDF_DIR, 0775, true);
            }
            $tujuan = PDF_DIR . '/bacaan-' . $id . '.pdf';
            if (!@move_uploaded_file($unggah['tmp_name'], $tujuan)) {
                $galat = 'Berkas PDF tidak dapat disimpan di server.';
            } else {
                $jumlah = pdf_jumlah_halaman($tujuan);
                if ($jumlah <= 0) {
                    @unlink($tujuan);
                    $galat = 'Jumlah halaman PDF tidak terbaca. Pastikan berkas PDF tidak rusak.';
                } else {
                    // Ganti PDF → halaman lama dibuang (salinan lokal ikut dibersihkan).
                    foreach (bacaan_halaman($id) as $h) {
                        media_hapus_lokal((string)$h['url']);
                    }
                    media_hapus_lokal((string)($bacaan['pdf_url'] ?? ''));
                    db()->prepare('DELETE FROM halaman WHERE bacaan_id = ?')->execute([$id]);

                    // Simpan salinan PDF asli (tautan unduh untuk admin) — proxy media diutamakan.
                    $namaAsli = (string)($unggah['name'] ?? 'bacaan.pdf');
                    $hasil = media_upload($tujuan, $namaAsli, 'application/pdf');
                    $pdfTersimpan = $hasil;

                    db()->prepare('UPDATE bacaan SET pdf_url = ?, pdf_nama = ?, jumlah_halaman = ?, halaman_siap = 0, selesai = 0, diubah = ? WHERE id = ?')
                        ->execute([$hasil['url'], $namaAsli, $jumlah, $sekarang, $id]);
                    catat_admin('unggah-pdf', $nilai['judul'] . ' — ' . $jumlah . ' halaman');
                    $b = bacaan_by_id($id);
                    flash('Berkas PDF tersimpan (' . $jumlah . ' halaman). Halaman gambar mulai diproses.', 'ok');
                    if (!empty($hasil['pesan'])) {
                        flash($hasil['pesan'], 'info');
                    }
                    redirect('admin_bacaan.php?id=' . $id . '&proses=1');
                }
            }
        }

        if ($galat === '') {
            flash($bacaan && !$adaUnggah ? 'Data bacaan diperbarui.' : 'Bacaan baru disimpan.');
            catat_admin('simpan-bacaan', $nilai['judul']);
            redirect($adaUnggah ? 'admin_bacaan.php?id=' . $id . '&proses=1' : 'admin.php');
        }
    }

    // Bila sampai di sini berarti ada galat → tampilkan kembali formulir.
    if ($galat !== '' && $id > 0) {
        $bacaan = bacaan_by_id($id);
    }
}

if ($id > 0 && !$bacaan) {
    flash('Bacaan tidak ditemukan.', 'gagal');
    redirect('admin.php');
}

$halaman = $bacaan ? bacaan_halaman((int)$bacaan['id']) : [];
$teksBacaan = $bacaan ? (int)($bacaan['jumlah_ayat'] ?? 0) : 0;
$kategori = kategori_list(false);
$mulaiProses = (int)($_GET['mulai'] ?? 0);
$perluProses = $bacaan && (int)$bacaan['selesai'] !== 1 && (int)$bacaan['jumlah_halaman'] > 0;
if ($mulaiProses <= 0) {
    $sudah = array_map(fn($h) => (int)$h['nomor'], $halaman);
    $mulaiProses = 1;
    while (in_array($mulaiProses, $sudah, true)) {
        $mulaiProses++;
    }
}

admin_atas(
    $bacaan ? 'Ubah Bacaan' : 'Tambah Bacaan',
    $bacaan ? $bacaan['judul'] : 'Unggah berkas PDF bacaan baru',
    'tambah',
    '<a class="tombol tombol-garis tombol-kecil" href="admin.php">' . ikon('kembali', 15) . ' Kembali</a>'
);
?>
<?= flash_tampil() ?>
<?php if ($galat !== ''): ?><div class="alert alert-gagal"><?= e($galat) ?></div><?php endif; ?>
<?php if (!pdf_siap()): ?>
    <div class="alert alert-gagal">Server belum menyediakan <strong>pdftoppm</strong> sehingga PDF tidak dapat diubah menjadi halaman gambar.</div>
<?php endif; ?>

<?php if ($bacaan && bacaan_tahap($bacaan)): ?>
    <?php /* Skema v15: judul sudah disiapkan pemilik, isinya belum dikembangkan. */ ?>
    <div class="alert alert-info" id="alertTahapBacaan">
        Bacaan ini masih <strong>tahap pengembangan</strong>: judulnya sudah tampil di halaman publik,
        tetapi isinya belum ada. Unggah PDF (atau isi teks per ayat lewat menu terkait) untuk
        mengaktifkan isinya — penanda tahap otomatis tidak dipakai lagi begitu bacaan punya isi.
    </div>
<?php endif; ?>

<?php if ($perluProses): ?>
<div class="kartu" id="kartuProses">
    <div class="kartu-judul">
        <div>
            <h2>Mengubah PDF menjadi halaman bacaan</h2>
            <p>Setiap halaman PDF diubah menjadi gambar agar dapat dibaca dengan jelas dan diperbesar.</p>
        </div>
    </div>
    <div class="kemajuan-teks">
        <span id="kemajuanTeks"><?= (int)$bacaan['halaman_siap'] ?> / <?= (int)$bacaan['jumlah_halaman'] ?> halaman siap</span>
        <span id="kemajuanCatatan"><?= (int)$bacaan['halaman_siap'] > 0 ? 'Melanjutkan proses yang tertunda.' : 'Siap diproses.' ?></span>
    </div>
    <div class="bilah-kemajuan"><span id="kemajuanIsi" style="width:<?= (int)$bacaan['jumlah_halaman'] > 0 ? number_format(((int)$bacaan['halaman_siap'] / max(1, (int)$bacaan['jumlah_halaman'])) * 100, 1, '.', '') : 0 ?>%"></span></div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:18px">
        <button type="button" class="tombol tombol-utama" id="tombolProses"
                data-id="<?= (int)$bacaan['id'] ?>"
                data-total="<?= (int)$bacaan['jumlah_halaman'] ?>"
                data-mulai="<?= (int)$mulaiProses ?>"
                data-csrf="<?= e(csrf_token()) ?>"
                data-auto="<?= isset($_GET['proses']) ? '1' : '0' ?>"
                data-alamat="admin_proses.php">
            <?= ikon('halaman', 17) ?> Proses Halaman
        </button>
        <a class="tombol tombol-garis" href="admin.php">Tutup</a>
    </div>
    <p style="margin:16px 0 0;font-size:.8rem;color:var(--tinta-3)">
        Proses berjalan bertahap di peramban ini. Bila koneksi terputus, buka halaman ini lagi dan proses akan dilanjutkan dari halaman yang belum selesai.
    </p>
    <?php if ($mulaiProses > 1): ?>
        <p style="margin:6px 0 0;font-size:.8rem;color:var(--tinta-3)">Halaman yang belum selesai: mulai dari halaman <?= (int)$mulaiProses ?>.</p>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php if ($teksBacaan > 0): ?>
<div class="kartu">
    <div class="kartu-judul">
        <div>
            <h2>Isi Bacaan: Teks per Ayat</h2>
            <?php $sebutanIsi = bacaan_sebutan((int)$bacaan['id']); ?>
            <p>Bacaan ini berisi <strong><?= (int)$teksBacaan ?> <?= e($sebutanIsi) ?></strong> — setiap <?= e($sebutanIsi) ?> memuat teks Arab berharakat, tulisan latin, dan terjemahannya. Berkas PDF tidak dipakai pada bacaan seperti ini.</p>
        </div>
        <div class="kartu-aksi">
            <a class="tombol tombol-garis tombol-kecil" href="bacaan.php?b=<?= e(urlencode($bacaan['slug'])) ?>" target="_blank" rel="noopener"><?= ikon('layar', 15) ?> Lihat Bacaan</a>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="kartu">
    <div class="kartu-judul">
        <div>
            <h2>Identitas Bacaan</h2>
            <p>Nama dan keterangan yang tampil pada halaman publik.</p>
        </div>
        <?php if ($bacaan && (int)$bacaan['selesai'] === 1): ?>
            <div class="kartu-aksi">
                <a class="tombol tombol-garis tombol-kecil" href="bacaan.php?b=<?= e(urlencode($bacaan['slug'])) ?>" target="_blank" rel="noopener"><?= ikon('layar', 15) ?> Lihat</a>
            </div>
        <?php endif; ?>
    </div>

    <form method="post" action="admin_bacaan.php<?= $id > 0 ? '?id=' . $id : '' ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="form-kisi">
            <div class="form-baris" style="grid-column:1/-1">
                <label for="judul">Judul Bacaan <span style="color:#A03428">*</span></label>
                <input class="isian" type="text" id="judul" name="judul" value="<?= e($nilai['judul']) ?>" required maxlength="120" placeholder="Contoh: Surat Yaasin dan Tahlil">
            </div>
            <div class="form-baris">
                <label for="kategori_id">Kategori</label>
                <select class="isian" id="kategori_id" name="kategori_id">
                    <option value="0">— Tanpa kategori —</option>
                    <?php foreach ($kategori as $k): ?>
                        <option value="<?= (int)$k['id'] ?>" <?= $nilai['kategori_id'] === (int)$k['id'] ? 'selected' : '' ?>><?= e($k['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-baris">
                <label for="urutan">Urutan Tampil</label>
                <input class="isian" type="number" id="urutan" name="urutan" value="<?= (int)$nilai['urutan'] ?>" min="0" step="1">
                <span class="petunjuk">Angka kecil tampil lebih dahulu.</span>
            </div>
            <div class="form-baris" style="grid-column:1/-1">
                <label for="keterangan">Keterangan Singkat</label>
                <textarea class="isian" id="keterangan" name="keterangan" rows="3" maxlength="400" placeholder="Penjelasan singkat isi bacaan (tampil pada kartu bacaan)."><?= e($nilai['keterangan']) ?></textarea>
            </div>
            <div class="form-baris">
                <label style="display:flex;align-items:center;gap:9px;font-weight:600">
                    <input type="checkbox" name="tampil" value="1" <?= $nilai['tampil'] === 1 ? 'checked' : '' ?> style="width:18px;height:18px">
                    Tampilkan di halaman publik
                </label>
            </div>
        </div>

        <?php if ($teksBacaan === 0): ?>
        <div class="unggah-kotak" style="margin-top:8px">
            <div class="ikon-besar"><?= ikon('unggah', 24) ?></div>
            <p>
                <?php if ($bacaan && $bacaan['pdf_nama']): ?>
                    PDF saat ini: <strong><?= e($bacaan['pdf_nama']) ?></strong> (<?= (int)$bacaan['jumlah_halaman'] ?> halaman).
                    <br>Unggah PDF baru untuk menggantinya — seluruh halaman lama akan diproses ulang.
                <?php else: ?>
                    Unggah berkas PDF bacaan (maks <?= e(rupiah_ukuran(UNGGAH_PDF_MAKS)) ?>).
                <?php endif; ?>
            </p>
            <input type="file" name="pdf" id="pdf" accept="application/pdf,.pdf">
            <?php if ($bacaan && $bacaan['pdf_url'] !== ''): ?>
                <p style="margin-top:10px;font-size:.8rem">
                    Salinan PDF asli: <a href="<?= e($bacaan['pdf_url']) ?>" target="_blank" rel="noopener">unduh / buka</a>
                </p>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:20px">
            <button class="tombol tombol-utama" type="submit"><?= ikon('kitab', 17) ?> <?= $bacaan ? 'Simpan Perubahan' : 'Simpan & Proses' ?></button>
            <a class="tombol tombol-garis" href="admin.php">Batal</a>
        </div>
    </form>
</div>

<?php if ($halaman): ?>
<div class="kartu">
    <div class="kartu-judul">
        <div>
            <h2>Halaman Tersimpan</h2>
            <p><?= count($halaman) ?> halaman gambar siap dibaca<?= count($halaman) > 24 ? ' — pratinjau 24 halaman pertama.' : '.' ?></p>
        </div>
    </div>
    <div class="halaman-pratinjau">
        <?php foreach (array_slice($halaman, 0, 24) as $h): ?>
            <div class="pratinjau-kotak">
                <img src="<?= e($h['url']) ?>" alt="Halaman <?= (int)$h['nomor'] ?>" loading="lazy">
                <span><?= (int)$h['nomor'] ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>
<?php admin_bawah(); ?>
