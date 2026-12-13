<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/admin_layout.php';
require_login();

$galat = '';
$ubah = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $aksi = (string)($_POST['aksi'] ?? '');

    if ($aksi === 'hapus') {
        $id = (int)($_POST['id'] ?? 0);
        $k = kategori_by_id($id);
        if (!$k) {
            flash('Kategori tidak ditemukan.', 'gagal');
            redirect('admin_kategori.php');
        }
        $jml = (int)db()->query('SELECT COUNT(*) FROM bacaan WHERE kategori_id = ' . $id)->fetchColumn();
        db()->prepare('UPDATE bacaan SET kategori_id = 0 WHERE kategori_id = ?')->execute([$id]);
        db()->prepare('DELETE FROM kategori WHERE id = ?')->execute([$id]);
        catat_admin('hapus-kategori', $k['nama']);
        flash('Kategori “' . $k['nama'] . '” dihapus.' . ($jml > 0 ? ' ' . $jml . ' bacaan dipindahkan ke tanpa kategori.' : ''));
        redirect('admin_kategori.php');
    }

    if ($aksi === 'aktif') {
        $id = (int)($_POST['id'] ?? 0);
        $k = kategori_by_id($id);
        if ($k) {
            $baru = (int)$k['aktif'] === 1 ? 0 : 1;
            db()->prepare('UPDATE kategori SET aktif = ? WHERE id = ?')->execute([$baru, $id]);
            flash('Kategori “' . $k['nama'] . '” ' . ($baru ? 'diaktifkan.' : 'dinonaktifkan.'), 'info');
        }
        redirect('admin_kategori.php');
    }

    if ($aksi === 'simpan') {
        $id = (int)($_POST['id'] ?? 0);
        $nama = trim((string)($_POST['nama'] ?? ''));
        $ikon = (string)($_POST['ikon'] ?? 'kitab');
        $keterangan = trim((string)($_POST['keterangan'] ?? ''));
        $urutan = (int)($_POST['urutan'] ?? 0);
        $aktif = isset($_POST['aktif']) ? 1 : 0;

        if (!isset(IKON_KATEGORI[$ikon])) {
            $ikon = 'kitab';
        }

        // --- Ikon pilihan kedua: GAMBAR UNGGAHAN Super Admin (skema v13) ---
        $lama = $id > 0 ? kategori_by_id($id) : null;
        $ikonGambar = $lama ? trim((string)$lama['ikon_gambar']) : '';
        $berkas = $_FILES['ikon_gambar'] ?? null;
        $adaBerkas = $berkas && (int)($berkas['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        $galatIkon = '';

        if ($adaBerkas) {
            $kodeGalat = (int)$berkas['error'];
            if ($kodeGalat === UPLOAD_ERR_INI_SIZE || $kodeGalat === UPLOAD_ERR_FORM_SIZE
                || (int)$berkas['size'] > UNGGAH_GAMBAR_MAKS) {
                // Termasuk berkas yang sudah ditolak server karena melampaui upload_max_filesize.
                $galatIkon = 'Ukuran ikon melebihi batas ' . rupiah_ukuran(UNGGAH_GAMBAR_MAKS) . '.';
            } elseif ($kodeGalat !== UPLOAD_ERR_OK) {
                $galatIkon = 'Ikon gagal diunggah (kode ' . $kodeGalat . ').';
            } elseif (gambar_validasi((string)$berkas['tmp_name']) === null) {
                $galatIkon = 'Ikon harus berupa gambar (JPG, PNG, WEBP, atau GIF).';
            } else {
                $hasil = media_upload((string)$berkas['tmp_name'], (string)$berkas['name'],
                                      (string)($berkas['type'] ?? 'image/png'));
                $baru = trim((string)$hasil['url']);
                if ($baru === '') {
                    $galatIkon = 'Ikon gagal disimpan. Coba lagi.';
                } else {
                    if ($ikonGambar !== '' && $ikonGambar !== $baru) {
                        media_hapus_lokal($ikonGambar); // salinan lokal lama tidak menumpuk
                    }
                    $ikonGambar = $baru;
                    if (($hasil['pesan'] ?? '') !== '') {
                        flash('Ikon tersimpan, tetapi ' . $hasil['pesan'], 'info');
                    }
                }
            }
        } elseif (isset($_POST['hapus_ikon_gambar']) && $ikonGambar !== '') {
            // Kembali ke ikon bawaan: berkas salinan lokal dibersihkan.
            media_hapus_lokal($ikonGambar);
            $ikonGambar = '';
        }

        if (panjang_teks($nama) < 2) {
            $galat = 'Nama kategori wajib diisi minimal 2 huruf.';
        } elseif ($galatIkon !== '') {
            $galat = $galatIkon; // perubahan tidak disimpan supaya ikon lama tidak hilang
        }

        if ($galat !== '') {
            $ubah = ['id' => $id, 'nama' => $nama, 'ikon' => $ikon, 'ikon_gambar' => $ikonGambar,
                     'keterangan' => $keterangan, 'urutan' => $urutan, 'aktif' => $aktif];
        } else {
            if ($id > 0) {
                $slug = $lama ? slug_unik($nama, 'kategori', $id) : slug_unik($nama, 'kategori');
                db()->prepare('UPDATE kategori SET nama = ?, slug = ?, ikon = ?, ikon_gambar = ?, keterangan = ?, urutan = ?, aktif = ? WHERE id = ?')
                    ->execute([$nama, $slug, $ikon, $ikonGambar, $keterangan, $urutan, $aktif, $id]);
                catat_admin('ubah-kategori', $nama);
                flash('Kategori diperbarui.');
            } else {
                $slug = slug_unik($nama, 'kategori');
                db()->prepare('INSERT INTO kategori (nama, slug, ikon, ikon_gambar, keterangan, urutan, aktif) VALUES (?,?,?,?,?,?,?)')
                    ->execute([$nama, $slug, $ikon, $ikonGambar, $keterangan, $urutan, $aktif]);
                catat_admin('tambah-kategori', $nama);
                flash('Kategori baru ditambahkan.');
            }
            redirect('admin_kategori.php');
        }
    }
}

if (!$ubah && isset($_GET['id'])) {
    $ubah = kategori_by_id((int)$_GET['id']);
    if (!$ubah) {
        flash('Kategori tidak ditemukan.', 'gagal');
        redirect('admin_kategori.php');
    }
}

$daftar = kategori_list(false);

admin_atas('Kategori Bacaan', 'Kelompokkan bacaan agar mudah ditemukan pembaca', 'kategori');
?>
<?= flash_tampil() ?>
<?php if ($galat !== ''): ?><div class="alert alert-gagal"><?= e($galat) ?></div><?php endif; ?>

<div class="kartu">
    <div class="kartu-judul">
        <div>
            <h2><?= $ubah ? 'Ubah Kategori' : 'Tambah Kategori' ?></h2>
            <p>Nama kategori tampil sebagai kartu di halaman depan.</p>
        </div>
        <?php if ($ubah): ?>
            <div class="kartu-aksi"><a class="tombol tombol-garis tombol-kecil" href="admin_kategori.php">Batal Ubah</a></div>
        <?php endif; ?>
    </div>
    <form method="post" action="admin_kategori.php" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="simpan">
        <input type="hidden" name="id" value="<?= (int)($ubah['id'] ?? 0) ?>">
        <div class="form-kisi">
            <div class="form-baris">
                <label for="nama">Nama Kategori <span style="color:#A03428">*</span></label>
                <input class="isian" type="text" id="nama" name="nama" value="<?= e($ubah['nama'] ?? '') ?>" required maxlength="60" placeholder="Contoh: Doa &amp; Dzikir">
            </div>
            <div class="form-baris">
                <label for="urutan">Urutan</label>
                <input class="isian" type="number" id="urutan" name="urutan" value="<?= (int)($ubah['urutan'] ?? 0) ?>" min="0">
            </div>
            <div class="form-baris" style="grid-column:1/-1">
                <label for="keterangan">Keterangan</label>
                <input class="isian" type="text" id="keterangan" name="keterangan" value="<?= e($ubah['keterangan'] ?? '') ?>" maxlength="160" placeholder="Penjelasan singkat kategori">
            </div>
            <div class="form-baris">
                <label style="display:flex;align-items:center;gap:9px;font-weight:600;margin-top:26px">
                    <input type="checkbox" name="aktif" value="1" <?= (!isset($ubah['aktif']) || (int)$ubah['aktif'] === 1) ? 'checked' : '' ?> style="width:18px;height:18px">
                    Tampilkan kategori
                </label>
            </div>
        </div>

        <?php /* ---- Ikon fitur utama: DUA pilihan (permintaan pemilik v1.11.0) ---- */ ?>
        <?php
        $ikonGambarSekarang = trim((string)($ubah['ikon_gambar'] ?? ''));
        $ikonBawaanSekarang = (string)($ubah['ikon'] ?? 'kitab');
        ?>
        <div class="ikon-pilih" id="ikonPilih">
            <div class="ikon-pilih-kepala">
                <h3>Ikon Fitur Utama</h3>
                <p>Pilih salah satu: <strong>ikon bawaan</strong> atau <strong>unggah ikon sendiri</strong>.
                   Ikon unggahan dipakai bila ada, menggantikan ikon bawaan.</p>
            </div>
            <div class="ikon-pilih-dua">
                <div class="ikon-opsi">
                    <span class="ikon-opsi-label">Pilihan 1 — Ikon Bawaan</span>
                    <select class="isian" id="ikon" name="ikon">
                        <?php foreach (IKON_KATEGORI as $kunci => $label): ?>
                            <option value="<?= e($kunci) ?>" <?= $ikonBawaanSekarang === $kunci ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="ikon-pratinjau">
                        <span class="ikon-pratinjau-kotak ubin-hijau"><?= ikon($ikonBawaanSekarang, 30) ?></span>
                        <small>Ikon bawaan: <?= e(IKON_KATEGORI[$ikonBawaanSekarang] ?? 'Kitab / Mushaf') ?></small>
                    </div>
                </div>
                <div class="ikon-opsi">
                    <span class="ikon-opsi-label">Pilihan 2 — Unggah Ikon Sendiri</span>
                    <input class="isian" type="file" id="ikon_gambar" name="ikon_gambar" accept="image/png,image/jpeg,image/webp,image/gif">
                    <small class="ikon-opsi-ket">PNG/JPG/WEBP/GIF, maksimal <?= e(rupiah_ukuran(UNGGAH_GAMBAR_MAKS)) ?>. Sebaiknya gambar persegi (mis. 256 × 256 px) berlatar transparan.</small>
                    <?php if ($ikonGambarSekarang !== ''): ?>
                        <div class="ikon-pratinjau" id="ikonPrinjauUnggahan">
                            <span class="ikon-pratinjau-kotak"><img class="ikon-unggahan" src="<?= e($ikonGambarSekarang) ?>" alt="Ikon unggahan" width="34" height="34"></span>
                            <small>Ikon unggahan sedang dipakai.</small>
                        </div>
                        <label class="ikon-hapus">
                            <input type="checkbox" name="hapus_ikon_gambar" value="1" style="width:17px;height:17px">
                            Hapus ikon unggahan (kembali ke ikon bawaan)
                        </label>
                    <?php else: ?>
                        <div class="ikon-pratinjau" id="ikonPrinjauUnggahan" hidden>
                            <span class="ikon-pratinjau-kotak"><img class="ikon-unggahan" src="" alt="Ikon unggahan" width="34" height="34"></span>
                            <small>Ikon unggahan sedang dipakai.</small>
                        </div>
                        <small class="ikon-opsi-ket">Belum ada ikon unggahan — kategori ini memakai ikon bawaan.</small>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <button class="tombol tombol-utama" type="submit"><?= ikon('kitab', 17) ?> <?= $ubah ? 'Simpan Perubahan' : 'Tambah Kategori' ?></button>
    </form>
</div>

<div class="kartu">
    <div class="kartu-judul"><div><h2>Daftar Kategori</h2><p><?= count($daftar) ?> kategori terdaftar.</p></div></div>
    <div class="tabel-wadah">
        <table class="tabel">
            <thead><tr><th style="width:52px">No</th><th>Nama</th><th>Keterangan</th><th style="width:90px">Urutan</th><th style="width:150px">Bacaan</th><th style="width:120px">Status</th><th style="width:210px">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($daftar as $i => $k): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong style="display:inline-flex;align-items:center;gap:8px"><?= kategori_ikon($k, 16) ?> <?= e($k['nama']) ?></strong><br><small style="color:var(--tinta-3)">/<?= e($k['slug']) ?><?= kategori_ikon_unggahan($k) ? ' · ikon unggahan' : '' ?></small></td>
                    <td><?= e($k['keterangan'] ?: '-') ?></td>
                    <td><?= (int)$k['urutan'] ?></td>
                    <td><?= (int)$k['jumlah'] ?></td>
                    <td><?= (int)$k['aktif'] === 1 ? '<span class="pil-status pil-siap">Aktif</span>' : '<span class="pil-status pil-draf">Nonaktif</span>' ?></td>
                    <td>
                        <div class="sel-aksi">
                            <a class="tombol tombol-garis tombol-kecil" href="admin_kategori.php?id=<?= (int)$k['id'] ?>">Ubah</a>
                            <form method="post" action="admin_kategori.php" class="row-form" style="display:inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="aksi" value="aktif">
                                <input type="hidden" name="id" value="<?= (int)$k['id'] ?>">
                                <button class="tombol tombol-garis tombol-kecil" type="submit"><?= (int)$k['aktif'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                            </form>
                            <form method="post" action="admin_kategori.php" class="row-form" style="display:inline"
                                  data-confirm="Hapus kategori “<?= e($k['nama']) ?>”? Bacaan di dalamnya tidak terhapus, hanya menjadi tanpa kategori.">
                                <?= csrf_field() ?>
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?= (int)$k['id'] ?>">
                                <button class="tombol tombol-putus tombol-kecil" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php admin_bawah(); ?>
