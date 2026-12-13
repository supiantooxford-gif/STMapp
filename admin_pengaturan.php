<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/admin_layout.php';
require_login();

$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $aksi = (string)($_POST['aksi'] ?? 'simpan');

    if ($aksi === 'simpan') {
        $mutu = (string)($_POST['mutu_halaman'] ?? 'tinggi');
        if (!isset(MUTU_DPI[$mutu])) {
            $mutu = 'tinggi';
        }
        // Hanya kunci yang benar-benar DIKIRIM formulir yang diubah, supaya isian yang
        // belum ada pada formulir versi lama tidak terhapus diam-diam.
        $isian = [
            'app_nama'       => 'app_nama',
            'app_slogan'     => 'app_slogan',
            'app_subjudul'   => 'app_subjudul',
            'slogan_beranda' => 'slogan_beranda',
            'moto_fitur'     => 'moto_fitur',
            'lembaga_nama'   => 'lembaga_nama',
            'lembaga_alamat' => 'lembaga_alamat',
            'beranda_judul'  => 'beranda_judul',
            'beranda_teks'   => 'beranda_teks',
            'footer_teks'    => 'footer_teks',
            'kredit_teks'    => 'kredit_teks',
            'wa_admin'       => 'wa_admin',
            'peta_embed'     => 'peta_embed',
            'tentang_teks'   => 'tentang_teks',
        ];
        foreach ($isian as $kunci => $field) {
            if (array_key_exists($field, $_POST)) {
                set_setting($kunci, trim((string)$_POST[$field]));
            }
        }
        set_setting('mutu_halaman', $mutu);
        catat_admin('simpan-setelan', 'Pengaturan tampilan diperbarui');
        flash('Pengaturan tampilan disimpan.');
        redirect('admin_pengaturan.php');
    }

    if ($aksi === 'unggah-logo') {
        $logo = $_FILES['logo'] ?? null;
        if (!$logo || (int)($logo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            $galat = 'Pilih berkas logo terlebih dahulu.';
        } elseif ((int)$logo['error'] !== UPLOAD_ERR_OK) {
            $galat = 'Logo gagal diunggah (kode ' . (int)$logo['error'] . ').';
        } elseif ((int)$logo['size'] > UNGGAH_GAMBAR_MAKS) {
            $galat = 'Ukuran logo melebihi ' . rupiah_ukuran(UNGGAH_GAMBAR_MAKS) . '.';
        } elseif (!gambar_validasi($logo['tmp_name'])) {
            $galat = 'Berkas logo harus berupa gambar (JPG, PNG, WEBP, atau GIF).';
        } else {
            $hasil = media_upload($logo['tmp_name'], (string)$logo['name'], (string)($logo['type'] ?? 'image/png'));
            set_setting('logo_url', $hasil['url']);
            catat_admin('unggah-logo', 'Logo aplikasi diperbarui');
            flash('Logo aplikasi diperbarui.' . (!empty($hasil['pesan']) ? ' ' . $hasil['pesan'] : ''));
            redirect('admin_pengaturan.php');
        }
    }

    if ($aksi === 'hapus-logo') {
        set_setting('logo_url', '');
        catat_admin('hapus-logo', 'Logo aplikasi dihapus');
        flash('Logo aplikasi dihapus.', 'info');
        redirect('admin_pengaturan.php');
    }

    if ($aksi === 'unggah-tentang-ikon') {
        $berkas = $_FILES['tentang_ikon'] ?? null;
        $adaBerkas = $berkas && (int)($berkas['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        if (!$adaBerkas) {
            $galat = 'Pilih berkas ikon Tentang Aplikasi terlebih dahulu.';
        } else {
            $kodeGalat = (int)$berkas['error'];
            if ($kodeGalat === UPLOAD_ERR_INI_SIZE || $kodeGalat === UPLOAD_ERR_FORM_SIZE
                || (int)$berkas['size'] > UNGGAH_GAMBAR_MAKS) {
                // Termasuk berkas yang sudah ditolak server karena melampaui upload_max_filesize
                // (pola yang sama dengan unggah ikon kategori di admin_kategori.php).
                $galat = 'Ukuran ikon melebihi batas ' . rupiah_ukuran(UNGGAH_GAMBAR_MAKS) . '.';
            } elseif ($kodeGalat !== UPLOAD_ERR_OK) {
                $galat = 'Ikon Tentang Aplikasi gagal diunggah (kode ' . $kodeGalat . ').';
            } elseif (gambar_validasi((string)$berkas['tmp_name']) === null) {
                $galat = 'Berkas ikon harus berupa gambar (JPG, PNG, WEBP, atau GIF).';
            } else {
                $hasil = media_upload((string)$berkas['tmp_name'], (string)$berkas['name'], (string)($berkas['type'] ?? 'image/png'));
                set_setting('tentang_ikon', trim((string)$hasil['url']));
                catat_admin('unggah-tentang-ikon', 'Ikon Tentang Aplikasi diperbarui');
                flash('Ikon Tentang Aplikasi diperbarui.' . (!empty($hasil['pesan']) ? ' ' . $hasil['pesan'] : ''));
                redirect('admin_pengaturan.php');
            }
        }
    }

    if ($aksi === 'hapus-tentang-ikon') {
        set_setting('tentang_ikon', '');
        catat_admin('hapus-tentang-ikon', 'Ikon Tentang Aplikasi dihapus');
        flash('Ikon Tentang Aplikasi dikembalikan ke ikon bawaan.', 'info');
        redirect('admin_pengaturan.php');
    }
}

$logo = setting('logo_url');
$tentangIkon = tentang_ikon_url();

admin_atas('Pengaturan Tampilan', 'Nama aplikasi, identitas lembaga, dan mutu halaman bacaan', 'pengaturan');
?>
<?= flash_tampil() ?>
<?php if ($galat !== ''): ?><div class="alert alert-gagal"><?= e($galat) ?></div><?php endif; ?>

<div class="kartu">
    <div class="kartu-judul">
        <div>
            <h2>Identitas &amp; Teks Halaman</h2>
            <p>Teks ini tampil pada halaman depan, kepala halaman, dan kaki halaman.</p>
        </div>
    </div>
    <form method="post" action="admin_pengaturan.php">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="simpan">
        <div class="form-kisi">
            <div class="form-baris">
                <label for="app_nama">Nama Aplikasi</label>
                <input class="isian" type="text" id="app_nama" name="app_nama" value="<?= e(setting('app_nama')) ?>" maxlength="60">
            </div>
            <div class="form-baris">
                <label for="app_slogan">Slogan</label>
                <input class="isian" type="text" id="app_slogan" name="app_slogan" value="<?= e(setting('app_slogan')) ?>" maxlength="120">
            </div>
            <div class="form-baris">
                <label for="app_subjudul">Subjudul di Bawah "STM Application"</label>
                <input class="isian" type="text" id="app_subjudul" name="app_subjudul" value="<?= e(setting('app_subjudul', SUBJUDUL_BAWAAN)) ?>" maxlength="90">
            </div>
            <div class="form-baris" style="grid-column:1/-1">
                <label for="slogan_beranda">Slogan Bilah Atas</label>
                <input class="isian" type="text" id="slogan_beranda" name="slogan_beranda" value="<?= e(setting('slogan_beranda', SLOGAN_BAWAAN)) ?>" maxlength="140">
                <span class="petunjuk">Tampil di tengah bilah atas halaman depan (boleh dipisah baris dengan Enter).</span>
            </div>
            <div class="form-baris" style="grid-column:1/-1">
                <label for="moto_fitur">Semboyan di Samping "Fitur Utama"</label>
                <input class="isian" type="text" id="moto_fitur" name="moto_fitur" value="<?= e(setting('moto_fitur', MOTO_FITUR_BAWAAN)) ?>" maxlength="90">
            </div>
            <div class="form-baris">
                <label for="lembaga_nama">Nama Lembaga</label>
                <input class="isian" type="text" id="lembaga_nama" name="lembaga_nama" value="<?= e(setting('lembaga_nama')) ?>" maxlength="140">
            </div>
            <div class="form-baris">
                <label for="lembaga_alamat">Alamat Lembaga</label>
                <input class="isian" type="text" id="lembaga_alamat" name="lembaga_alamat" value="<?= e(setting('lembaga_alamat')) ?>" maxlength="180">
                <span class="petunjuk">Tampil pada bagian <strong>Tentang Aplikasi</strong> di halaman depan.</span>
            </div>
            <div class="form-baris" style="grid-column:1/-1">
                <label for="peta_embed">Tautan Peta (Google Maps)</label>
                <input class="isian" type="text" id="peta_embed" name="peta_embed" value="<?= e(setting('peta_embed')) ?>" maxlength="600" placeholder="https://www.google.com/maps/embed?pb=…">
                <span class="petunjuk">Peta pada bagian <strong>Tentang Aplikasi</strong>. Buka Google Maps → Bagikan → Sematkan peta → salin alamat di dalam <code>src="…"</code> iframe. Bila dikosongkan, peta dibuat otomatis dari Alamat Lembaga.</span>
            </div>
            <div class="form-baris" style="grid-column:1/-1">
                <label for="beranda_judul">Judul Halaman Depan</label>
                <input class="isian" type="text" id="beranda_judul" name="beranda_judul" value="<?= e(setting('beranda_judul')) ?>" maxlength="140">
            </div>
            <div class="form-baris" style="grid-column:1/-1">
                <label for="beranda_teks">Keterangan Halaman Depan</label>
                <textarea class="isian" id="beranda_teks" name="beranda_teks" rows="3" maxlength="500"><?= e(setting('beranda_teks')) ?></textarea>
            </div>
            <div class="form-baris" style="grid-column:1/-1">
                <label for="footer_teks">Kalimat pada Kaki Halaman</label>
                <textarea class="isian" id="footer_teks" name="footer_teks" rows="2" maxlength="300"><?= e(setting('footer_teks')) ?></textarea>
            </div>
            <div class="form-baris" style="grid-column:1/-1">
                <label for="kredit_teks">Teks Kredit (kaki halaman)</label>
                <input class="isian" type="text" id="kredit_teks" name="kredit_teks" value="<?= e(setting('kredit_teks', KREDIT_BAWAAN)) ?>" maxlength="160">
                <span class="petunjuk">Contoh: Dikembangkan oleh Santine Sirojuth Tholibiin Sidomukti Mootilango.</span>
            </div>
            <div class="form-baris" style="grid-column:1/-1">
                <label for="tentang_teks">Teks "Tentang Aplikasi" (satu baris = satu butir)</label>
                <textarea class="isian" id="tentang_teks" name="tentang_teks" rows="6" maxlength="5000"><?= e(setting('tentang_teks', TENTANG_TEKS_BAWAAN)) ?></textarea>
                <span class="petunjuk">Tampil sebagai butir bertanda centang pada bagian <strong>Tentang Aplikasi</strong> di halaman depan. Judulnya memakai <em>Nama Lembaga</em>, paragrafnya <em>Keterangan Halaman Depan</em>. Satu baris = satu butir; tulisan boleh panjang (maks 5.000 karakter).</span>
            </div>
            <div class="form-baris">
                <label for="wa_admin">Nomor WhatsApp Pengelola</label>
                <input class="isian" type="text" id="wa_admin" name="wa_admin" value="<?= e(setting('wa_admin')) ?>" maxlength="30" placeholder="Contoh: 081234567890">
                <span class="petunjuk">Tampil pada bagian <strong>Tentang Aplikasi</strong> dan tautan bantuan di kaki halaman (opsional).</span>
            </div>
            <div class="form-baris">
                <label for="mutu_halaman">Mutu Halaman PDF</label>
                <select class="isian" id="mutu_halaman" name="mutu_halaman">
                    <option value="standar" <?= setting('mutu_halaman') === 'standar' ? 'selected' : '' ?>>Standar — 150 dpi (berkas kecil)</option>
                    <option value="tinggi" <?= setting('mutu_halaman') === 'tinggi' ? 'selected' : '' ?>>Tinggi — 200 dpi (disarankan)</option>
                    <option value="sangat" <?= setting('mutu_halaman') === 'sangat' ? 'selected' : '' ?>>Sangat tinggi — 250 dpi (teks kecil/harakat)</option>
                </select>
                <span class="petunjuk">Berlaku untuk halaman yang diproses setelah pengaturan disimpan.</span>
            </div>
        </div>
        <button class="tombol tombol-utama" type="submit"><?= ikon('setelan', 17) ?> Simpan Pengaturan</button>
    </form>
</div>

<div class="kartu">
    <div class="kartu-judul">
        <div>
            <h2>Logo Aplikasi</h2>
            <p>Langsung menggantikan lambang pada bilah atas halaman publik, bagian pembuka halaman depan, ikon tab peramban, dan panel admin.</p>
        </div>
    </div>
    <div style="display:flex;gap:22px;flex-wrap:wrap;align-items:flex-start">
        <div style="width:92px;height:92px;border-radius:50%;overflow:hidden;display:grid;place-items:center;background:linear-gradient(135deg,var(--hijau-800),var(--hijau-950));border:2px solid rgba(205,169,74,.6);color:var(--emas-300);font-family:var(--font-judul)">
            <?php if ($logo !== ''): ?>
                <img src="<?= e($logo) ?>" alt="Logo aplikasi" style="width:100%;height:100%;object-fit:cover">
            <?php else: ?>
                <span style="font-size:1.6rem">ST</span>
            <?php endif; ?>
        </div>
        <div style="flex:1 1 320px">
            <form method="post" action="admin_pengaturan.php" enctype="multipart/form-data" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
                <?= csrf_field() ?>
                <input type="hidden" name="aksi" value="unggah-logo">
                <input type="file" name="logo" accept="image/*" style="font-size:.84rem">
                <button class="tombol tombol-utama tombol-kecil" type="submit"><?= ikon('unggah', 15) ?> Unggah Logo</button>
            </form>
            <p style="font-size:.8rem;color:var(--tinta-3);margin-top:10px">Gambar persegi disarankan, maks <?= e(rupiah_ukuran(UNGGAH_GAMBAR_MAKS)) ?>.</p>
            <?php if ($logo !== ''): ?>
                <form method="post" action="admin_pengaturan.php" data-confirm="Hapus logo aplikasi?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="aksi" value="hapus-logo">
                    <button class="tombol tombol-putus tombol-kecil" type="submit">Hapus Logo</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php /* Permintaan pemilik v1.11.2: ikon menu "Tentang Aplikasi" diganti gambar sendiri. */ ?>
<div class="kartu" id="cardTentangIkon">
    <div class="kartu-judul">
        <div>
            <h2>Ikon Tentang Aplikasi</h2>
            <p>Menggantikan ikon menu <strong>Tentang Aplikasi</strong> pada bilah sisi halaman depan.
               Bila belum diunggah, menu itu memakai ikon bawaan.</p>
        </div>
    </div>
    <div style="display:flex;gap:22px;flex-wrap:wrap;align-items:flex-start">
        <div class="tentang-ikon-pratinjau" style="<?= $tentangIkon !== '' ? 'background:none;border-color:transparent' : '' ?>">
            <?php if ($tentangIkon !== ''): ?>
                <img src="<?= e($tentangIkon) ?>" alt="Ikon Tentang Aplikasi" style="width:100%;height:100%;object-fit:contain;display:block">
            <?php else: ?>
                <?= ikon('info', 34) ?>
            <?php endif; ?>
        </div>
        <div style="flex:1 1 320px">
            <form method="post" action="admin_pengaturan.php" enctype="multipart/form-data" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
                <?= csrf_field() ?>
                <input type="hidden" name="aksi" value="unggah-tentang-ikon">
                <input type="file" name="tentang_ikon" id="tentang_ikon" accept="image/png,image/jpeg,image/webp,image/gif" style="font-size:.84rem">
                <button class="tombol tombol-utama tombol-kecil" type="submit"><?= ikon('unggah', 15) ?> Unggah Ikon</button>
            </form>
            <p style="font-size:.8rem;color:var(--tinta-3);margin-top:10px">PNG/JPG/WEBP/GIF, maks <?= e(rupiah_ukuran(UNGGAH_GAMBAR_MAKS)) ?>.
               Sebaiknya gambar persegi (mis. 256 × 256 px); ikon akan ditampilkan memenuhi kotak menu.</p>
            <?php if ($tentangIkon !== ''): ?>
                <form method="post" action="admin_pengaturan.php" data-confirm="Kembalikan ikon Tentang Aplikasi ke ikon bawaan?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="aksi" value="hapus-tentang-ikon">
                    <button class="tombol tombol-putus tombol-kecil" type="submit">Hapus Ikon</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php admin_bawah(); ?>
