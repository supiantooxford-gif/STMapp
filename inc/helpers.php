<?php
/**
 * Penolong umum STM App.
 */

function e($teks): string
{
    return htmlspecialchars((string)$teks, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $tujuan): void
{
    header('Location: ' . $tujuan);
    exit;
}

/* ------------------------------------------------------------------ Setelan */

/** Kunci setelan yang boleh ditulis (set_setting diam-diam membuang kunci lain). */
function setting_kolom(): array
{
    return ['app_nama', 'app_slogan', 'app_subjudul', 'slogan_beranda', 'moto_fitur',
            'lembaga_nama', 'lembaga_alamat', 'beranda_judul',
            'beranda_teks', 'footer_teks', 'kredit_teks', 'wa_admin', 'logo_url', 'peta_embed',
            'tentang_teks', 'tentang_ikon', 'mutu_halaman'];
}

function setting_semua(): array
{
    static $cache = null;
    if (is_array($cache)) {
        return $cache;
    }
    $cache = [];
    foreach (db()->query('SELECT kunci, nilai FROM app_pengaturan') as $r) {
        $cache[$r['kunci']] = (string)$r['nilai'];
    }
    return $cache;
}

function setting(string $kunci, string $bawaan = ''): string
{
    $semua = setting_semua();
    return array_key_exists($kunci, $semua) ? $semua[$kunci] : $bawaan;
}

function set_setting(string $kunci, string $nilai): void
{
    if (!in_array($kunci, setting_kolom(), true)) {
        return;
    }
    $st = db()->prepare('INSERT INTO app_pengaturan (kunci, nilai) VALUES (?,?) ON CONFLICT(kunci) DO UPDATE SET nilai = excluded.nilai');
    $st->execute([$kunci, $nilai]);
    setting_semua();
}

/* --------------------------------------------------------------- Sesi & akun */

function user_saat_ini(): ?array
{
    $id = (int)($_SESSION['user_id'] ?? 0);
    if ($id <= 0) {
        return null;
    }
    static $user = null;
    if (is_array($user) && (int)$user['id'] === $id) {
        return $user;
    }
    $st = db()->prepare('SELECT * FROM users WHERE id = ? AND aktif = 1');
    $st->execute([$id]);
    $u = $st->fetch();
    $user = $u ?: null;
    return $user;
}

function require_login(): void
{
    if (!user_saat_ini()) {
        flash('Silakan masuk terlebih dahulu.', 'gagal');
        redirect('masuk.php');
    }
}

function sandi_bawaan(): bool
{
    $u = user_saat_ini();
    if (!$u) {
        return false;
    }
    return password_verify('admin123', (string)$u['sandi']);
}

function catat_admin(string $aksi, string $keterangan = ''): void
{
    $u = user_saat_ini();
    $st = db()->prepare('INSERT INTO log_admin (user_id, nama, aksi, keterangan, waktu) VALUES (?,?,?,?,?)');
    $st->execute([$u['id'] ?? 0, $u['nama'] ?? '', $aksi, $keterangan, date('Y-m-d H:i:s')]);
}

/* ------------------------------------------------------------- CSRF & pesan */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_cek(): void
{
    $kirim = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF'] ?? '');
    if (!is_string($kirim) || !hash_equals(csrf_token(), $kirim)) {
        http_response_code(419);
        exit('Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.');
    }
}

function flash(string $pesan, string $jenis = 'ok'): void
{
    $_SESSION['flash'][] = ['pesan' => $pesan, 'jenis' => $jenis];
}

function flash_ambil(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function flash_tampil(): string
{
    $keluar = '';
    foreach (flash_ambil() as $f) {
        $klas = $f['jenis'] === 'gagal' ? 'alert alert-gagal' : ($f['jenis'] === 'info' ? 'alert alert-info' : 'alert alert-ok');
        $keluar .= '<div class="' . $klas . '" role="status">' . e($f['pesan']) . '</div>';
    }
    return $keluar;
}

/* --------------------------------------------------------------------- Teks */

function slug_buat(string $teks): string
{
    $teks = strtolower(trim($teks));
    $teks = preg_replace('/[^a-z0-9]+/', '-', $teks) ?? '';
    $teks = trim($teks, '-');
    return $teks !== '' ? $teks : 'bacaan';
}

/** Slug unik pada sebuah tabel (menambahkan -2, -3, … bila sudah dipakai). */
function slug_unik(string $teks, string $tabel, int $abaikanId = 0): string
{
    $dasar = slug_buat($teks);
    $slug = $dasar;
    $n = 2;
    $st = db()->prepare("SELECT COUNT(*) FROM {$tabel} WHERE slug = ? AND id <> ?");
    while (true) {
        $st->execute([$slug, $abaikanId]);
        if ((int)$st->fetchColumn() === 0) {
            return $slug;
        }
        $slug = $dasar . '-' . $n;
        $n++;
    }
}

/** Panjang teks (UTF-8 bila mbstring tersedia, cadangan tanpa mbstring). */
function panjang_teks(string $teks): int
{
    return function_exists('mb_strlen') ? mb_strlen($teks, 'UTF-8') : strlen($teks);
}

function tanggal_id(?string $waktu): string
{
    if (!$waktu) {
        return '-';
    }
    $ts = strtotime($waktu);
    if ($ts === false) {
        return '-';
    }
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
              'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    return date('j', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}

function rupiah_ukuran(int $byte): string
{
    if ($byte >= 1024 * 1024) {
        return number_format($byte / (1024 * 1024), 1, ',', '.') . ' MB';
    }
    if ($byte >= 1024) {
        return number_format($byte / 1024, 0, ',', '.') . ' KB';
    }
    return $byte . ' B';
}

/** Ubah nomor WhatsApp lokal menjadi tautan wa.me (62…). */
function wa_tautan(string $nomor, string $pesan = ''): string
{
    $angka = preg_replace('/[^0-9]/', '', $nomor) ?? '';
    if ($angka === '') {
        return '';
    }
    if (str_starts_with($angka, '0')) {
        $angka = '62' . substr($angka, 1);
    } elseif (str_starts_with($angka, '8')) {
        $angka = '62' . $angka;
    }
    return 'https://wa.me/' . $angka . ($pesan !== '' ? '?text=' . rawurlencode($pesan) : '');
}

/* ------------------------------------------------------ Logo, alamat, peta */

/**
 * Lambang aplikasi. Logo yang diunggah Super Admin (Pengaturan Tampilan) SELALU dipakai
 * lebih dahulu; lambang bawaan hanya cadangan bila belum ada logo.
 * SATU SUMBER — jangan menulis path/logo langsung di halaman.
 */
function logo_tampil(): string
{
    $logo = trim(setting('logo_url'));
    return $logo !== '' ? $logo : 'assets/logo-stm.svg';
}

/** True bila logo masih lambang bawaan (belum diunggah Super Admin). */
function logo_bawaan(): bool
{
    return trim(setting('logo_url')) === '';
}

/* ------------------------------------------------- Ikon menu Tentang Aplikasi */

/**
 * Ikon menu **Tentang Aplikasi** pada bilah sisi.
 *
 * Sejak v1.11.2 Super Admin dapat mengunggah ikon sendiri (Pengaturan Tampilan → Ikon Tentang
 * Aplikasi). Bila ada, gambar itu yang dipakai; bila belum ada, ikon bawaan `ikon('info')`.
 * SATU SUMBER — jangan mencetak `ikon('info')` langsung di halaman/bilah sisi.
 */
function tentang_ikon_url(): string
{
    return trim(setting('tentang_ikon'));
}

/** True bila menu Tentang Aplikasi memakai ikon unggahan. */
function tentang_ikon_unggahan(): bool
{
    return tentang_ikon_url() !== '';
}

/**
 * Markup ikon menu Tentang Aplikasi. Kelas penanda `...-gambar` WAJIB agar ikon unggahan
 * mengisi penuh kotaknya (lihat `assets/style.css` blok "IKON UNGGAHAN TAMPIL PENUH").
 */
function tentang_ikon(int $ukuran = 19): string
{
    if (tentang_ikon_unggahan()) {
        return '<img class="ikon-unggahan" src="' . e(tentang_ikon_url()) . '" alt="" width="'
            . (int)$ukuran . '" height="' . (int)$ukuran . '" loading="lazy" decoding="async">';
    }
    return ikon('info', $ukuran);
}

/** Alamat lembaga (dipakai bagian Tentang Aplikasi & kaki halaman). */
function lembaga_alamat(): string
{
    return trim(setting('lembaga_alamat'));
}

/**
 * Sumber iframe peta untuk bagian Tentang Aplikasi.
 * Diutamakan tautan semat (embed) yang diisi Super Admin; bila kosong, peta dibuat
 * otomatis dari Alamat Lembaga (Google Maps tanpa kunci API).
 */
function peta_src(): string
{
    $embed = trim(setting('peta_embed'));
    if ($embed !== '' && preg_match('#^https?://#i', $embed)) {
        return $embed;
    }
    $alamat = lembaga_alamat();
    if ($alamat === '') {
        return '';
    }
    return 'https://www.google.com/maps?q=' . rawurlencode($alamat) . '&output=embed';
}

/** Tautan "buka di Google Maps" (tab baru) untuk alamat lembaga. */
function peta_buka_src(): string
{
    $alamat = lembaga_alamat();
    if ($alamat !== '') {
        return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($alamat);
    }
    // Alamat kosong tetapi tautan semat berisi koordinat (…!2d<lng>!3d<lat>) → pakai koordinatnya.
    $embed = trim(setting('peta_embed'));
    if ($embed !== '' && preg_match('#!2d(-?[0-9.]+)!3d(-?[0-9.]+)#', urldecode($embed), $m)) {
        return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($m[2] . ',' . $m[1]);
    }
    return '';
}

/** Nomor WhatsApp pengelola apa adanya (untuk ditampilkan sebagai teks). */
function wa_nomor(): string
{
    return trim(setting('wa_admin'));
}

/**
 * Butir teks bagian "Tentang Aplikasi" halaman depan — DIISI SUPER ADMIN
 * (Pengaturan Tampilan). Satu baris = satu butir; baris kosong diabaikan.
 *
 * @return string[]
 */
function tentang_butir(): array
{
    $teks = setting('tentang_teks', TENTANG_TEKS_BAWAAN);
    $hasil = [];
    foreach (preg_split('/\r\n|\r|\n/', $teks) ?: [] as $baris) {
        $baris = trim($baris);
        if ($baris !== '') {
            $hasil[] = $baris;
        }
    }
    return $hasil;
}

/* ----------------------------------------------------------------------- Ikon */

function ikon(string $nama, int $ukuran = 20): string
{
    $isi = [
        'kitab'   => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H19v15.5H6.5A2.5 2.5 0 0 0 4 21V5.5Z"/><path d="M8 7h7M8 11h7"/>',
        'tasbih'  => '<circle cx="12" cy="6" r="2.2"/><circle cx="6.5" cy="12" r="2.2"/><circle cx="17.5" cy="12" r="2.2"/><circle cx="9" cy="18" r="2.2"/><circle cx="15" cy="18" r="2.2"/>',
        'tangan'  => '<path d="M7 20v-5l-2-2.5a1.6 1.6 0 0 1 2.4-2.1L9 12V5.5a1.6 1.6 0 0 1 3.2 0V10m0 0V4.5a1.6 1.6 0 0 1 3.2 0V11m0 0V7a1.6 1.6 0 0 1 3.2 0v7.5c0 3-2.2 5.5-5.4 5.5H9"/>',
        'masjid'  => '<path d="M4 21V11a8 8 0 0 1 16 0v10"/><path d="M9 21v-4a3 3 0 0 1 6 0v4"/><path d="M2 21h20"/><path d="M12 3V1"/>',
        'bulan'   => '<path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5Z"/>',
        'bintang' => '<path d="m12 3 2.6 5.6 6 .7-4.5 4.1 1.2 6-5.3-3.1-5.3 3.1 1.2-6L3.4 9.3l6-.7L12 3Z"/>',
        'surat'   => '<path d="M7 3h7l4 4v14H7z"/><path d="M14 3v4h4M10 12h5M10 16h5"/>',
        'hati'    => '<path d="M12 20s-7-4.3-7-9.2A3.9 3.9 0 0 1 12 8a3.9 3.9 0 0 1 7 2.8C19 15.7 12 20 12 20Z"/>',
        'cari'    => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/>',
        'panah'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'kembali' => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
        'kunci'   => '<rect x="5" y="10" width="14" height="10" rx="2.4"/><path d="M8.5 10V7.5a3.5 3.5 0 0 1 7 0V10"/>',
        'unggah'  => '<path d="M12 16V4m0 0L7.5 8.5M12 4l4.5 4.5"/><path d="M4 16v2.5A1.5 1.5 0 0 0 5.5 20h13a1.5 1.5 0 0 0 1.5-1.5V16"/>',
        'daftar'  => '<path d="M8 6h12M8 12h12M8 18h12"/><circle cx="4" cy="6" r="1"/><circle cx="4" cy="12" r="1"/><circle cx="4" cy="18" r="1"/>',
        'setelan' => '<circle cx="12" cy="12" r="3"/><path d="M12 2.8v2.4M12 18.8v2.4M4.5 4.5l1.7 1.7M17.8 17.8l1.7 1.7M2.8 12h2.4M18.8 12h2.4M4.5 19.5l1.7-1.7M17.8 6.2l1.7-1.7"/>',
        'keluar'  => '<path d="M15 5H6a1.5 1.5 0 0 0-1.5 1.5v11A1.5 1.5 0 0 0 6 19h9"/><path d="M14 12h8m-3-3 3 3-3 3"/>',
        'tutup'   => '<path d="m6 6 12 12M18 6 6 18"/>',
        'zoom-in' => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5M11 8.5v5M8.5 11h5"/>',
        'zoom-out'=> '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5M8.5 11h5"/>',
        'layar'   => '<path d="M4 9V5.5A1.5 1.5 0 0 1 5.5 4H9M15 4h3.5A1.5 1.5 0 0 1 20 5.5V9M20 15v3.5a1.5 1.5 0 0 1-1.5 1.5H15M9 20H5.5A1.5 1.5 0 0 1 4 18.5V15"/>',
        'gulir'   => '<path d="M12 4v16M8 8l4-4 4 4M8 16l4 4 4-4"/>',
        'halaman' => '<rect x="4" y="3.5" width="16" height="17" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/>',
        'kanan'   => '<path d="m9 6 6 6-6 6"/>',
        'rumah'   => '<path d="M4 11.5 12 4.5l8 7"/><path d="M6.5 10.5V20h11v-9.5"/><path d="M10.5 20v-5h3v5"/>',
        'orang'   => '<circle cx="12" cy="8" r="3.6"/><path d="M5 20c0-3.4 3.1-5.6 7-5.6s7 2.2 7 5.6"/>',
        'info'    => '<circle cx="12" cy="12" r="8.5"/><path d="M12 11v5.5M12 7.6v.6"/>',
        'tanya'   => '<circle cx="12" cy="12" r="8.5"/><path d="M9.6 9.4a2.5 2.5 0 1 1 3.4 2.4c-.7.3-1 .9-1 1.6v.4"/><circle cx="12" cy="17" r=".8" fill="currentColor" stroke="none"/>',
        'centang' => '<circle cx="12" cy="12" r="8.5"/><path d="m8.2 12.3 2.5 2.5 5-5.2"/>',
        'tameng'  => '<path d="M12 3.5 19 6v5.4c0 4.2-2.9 7.4-7 9.1-4.1-1.7-7-4.9-7-9.1V6Z"/><path d="m8.7 12.2 2.3 2.3 4.3-4.4"/>',
        'kilat'   => '<path d="M13.4 3 6.5 13.2h4.4L10 21l7.5-10.6h-4.6Z"/>',
        'grup'    => '<circle cx="9" cy="9" r="3.1"/><path d="M3.4 19c0-2.9 2.6-4.8 5.6-4.8s5.6 1.9 5.6 4.8"/><path d="M16.2 6.3a3 3 0 0 1 0 5.6M17.8 19c0-2.3-.9-3.8-2.4-4.6"/>',
        'tunjuk'  => '<path d="M9 20v-4.4l-1.7-2.2a1.5 1.5 0 0 1 2.3-1.9l1.2 1.3V7.4a1.5 1.5 0 0 1 3 0v4.4m0-2.3a1.5 1.5 0 0 1 3 0v6.1c0 2.4-1.8 4.4-4.3 4.4H10"/>',
        'bola'    => '<circle cx="12" cy="12" r="8.5"/><path d="M3.6 12h16.8M12 3.5c2.6 2.4 2.6 14.6 0 17M12 3.5c-2.6 2.4-2.6 14.6 0 17"/>',
        'kalender'=> '<rect x="3.6" y="5.2" width="16.8" height="15" rx="2.2"/><path d="M3.6 9.6h16.8M8.4 3.6v3.2M15.6 3.6v3.2"/>',
        'bendera' => '<path d="M6.2 21V3.6"/><path d="M6.2 4.6h11.2l-2.1 4 2.1 4H6.2"/>',
        'buku'    => '<path d="M12 6.4C10.2 5.3 7.8 5 4.5 5.2v13.4c3.3-.2 5.7.1 7.5 1.2 1.8-1.1 4.2-1.4 7.5-1.2V5.2c-3.3-.2-5.7.1-7.5 1.2Z"/><path d="M12 6.4v13.4"/>',

        'kiri'    => '<path d="m15 6-6 6 6 6"/>',
    ];
    $path = $isi[$nama] ?? $isi['kitab'];
    return '<svg class="ikon" viewBox="0 0 24 24" width="' . $ukuran . '" height="' . $ukuran
        . '" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . $path . '</svg>';
}

/* ------------------------------------------------------------ Data kategori */

/**
 * Ikon SATU kategori untuk dicetak di halaman.
 *
 * Sejak skema v13 Super Admin memilih salah satu dari DUA pilihan ikon tiap fitur utama:
 *  - **ikon bawaan** (`kategori.ikon` = kunci pada IKON_KATEGORI) → SVG `ikon()`,
 *  - **ikon unggahan sendiri** (`kategori.ikon_gambar` = URL CDN/berkas) → `<img>`.
 * Ikon unggahan selalu menang bila ada. Jangan menulis `ikon($k['ikon'])` langsung di halaman;
 * pakai fungsi ini supaya kedua pilihan itu berlaku di semua tempat (ubin halaman depan,
 * bilah sisi, pil kategori, panel admin).
 */
function kategori_ikon(array $kategori, int $ukuran = 20): string
{
    $gambar = trim((string)($kategori['ikon_gambar'] ?? ''));
    if ($gambar !== '') {
        return '<img class="ikon-unggahan" src="' . e($gambar) . '" alt="" width="' . (int)$ukuran
            . '" height="' . (int)$ukuran . '" loading="lazy" decoding="async">';
    }
    return ikon((string)($kategori['ikon'] ?? 'kitab'), $ukuran);
}

/** Benar bila kategori memakai ikon unggahan sendiri (bukan ikon bawaan). */
function kategori_ikon_unggahan(array $kategori): bool
{
    return trim((string)($kategori['ikon_gambar'] ?? '')) !== '';
}

function kategori_list(bool $hanyaAktif = true): array
{
    $sql = 'SELECT k.*, (SELECT COUNT(*) FROM bacaan b WHERE b.kategori_id = k.id AND b.tampil = 1
                          AND ((b.selesai = 1 AND (b.halaman_siap > 0 OR EXISTS (SELECT 1 FROM ayat a WHERE a.bacaan_id = b.id)))
                               OR b.tahap = 1)) AS jumlah
            FROM kategori k';
    if ($hanyaAktif) {
        $sql .= ' WHERE k.aktif = 1';
    }
    $sql .= ' ORDER BY k.urutan, k.nama';
    return db()->query($sql)->fetchAll();
}

function kategori_by_id(int $id): ?array
{
    $st = db()->prepare('SELECT * FROM kategori WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function kategori_by_slug(string $slug): ?array
{
    $st = db()->prepare('SELECT * FROM kategori WHERE slug = ?');
    $st->execute([$slug]);
    return $st->fetch() ?: null;
}

/* -------------------------------------------------------------- Data bacaan */

function bacaan_saring(): array
{
    return [
        'search'   => trim((string)($_GET['cari'] ?? '')),
        'kategori' => trim((string)($_GET['kategori'] ?? '')),
    ];
}

/**
 * Daftar bacaan. $mode 'publik' hanya yang tampil & sudah selesai diproses.
 */
function bacaan_list(array $saring = [], string $mode = 'publik', int $batas = 0): array
{
    $where = [];
    $nilai = [];
    if ($mode === 'publik') {
        // Bacaan publik = sudah selesai DAN punya isi (gambar halaman PDF atau ayat teks).
        // Sejak skema v15 ikut tampil bacaan bertanda `tahap = 1`: judulnya sudah disiapkan
        // pemilik tetapi isinya belum dikembangkan ("Segera" / tahap pengembangan).
        $where[] = 'b.tampil = 1 AND ('
            . ' (b.selesai = 1 AND (b.halaman_siap > 0 OR EXISTS (SELECT 1 FROM ayat a WHERE a.bacaan_id = b.id)))'
            . ' OR b.tahap = 1)';
    }
    if (($saring['kategori'] ?? '') !== '') {
        $where[] = 'k.slug = ?';
        $nilai[] = $saring['kategori'];
    }
    if (($saring['search'] ?? '') !== '') {
        $kata = preg_split('/\s+/', (string)$saring['search']) ?: [];
        foreach ($kata as $k) {
            $where[] = '(b.judul LIKE ? OR b.keterangan LIKE ? OR k.nama LIKE ?)';
            $like = '%' . $k . '%';
            array_push($nilai, $like, $like, $like);
        }
    }
    $sql = 'SELECT b.*, k.nama AS kategori_nama, k.slug AS kategori_slug, k.ikon AS kategori_ikon,
                   (SELECT COUNT(*) FROM ayat a WHERE a.bacaan_id = b.id) AS jumlah_ayat,
                   (SELECT url FROM halaman h WHERE h.bacaan_id = b.id ORDER BY h.nomor LIMIT 1) AS sampul
            FROM bacaan b LEFT JOIN kategori k ON k.id = b.kategori_id';
    if ($where) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }
    $sql .= ' ORDER BY b.urutan, b.judul';
    if ($batas > 0) {
        $sql .= ' LIMIT ' . (int)$batas;
    }
    $st = db()->prepare($sql);
    $st->execute($nilai);
    return $st->fetchAll();
}

function bacaan_by_slug(string $slug): ?array
{
    $st = db()->prepare('SELECT b.*, k.nama AS kategori_nama, k.slug AS kategori_slug, k.ikon AS kategori_ikon,
                         (SELECT COUNT(*) FROM ayat a WHERE a.bacaan_id = b.id) AS jumlah_ayat
                         FROM bacaan b LEFT JOIN kategori k ON k.id = b.kategori_id WHERE b.slug = ?');
    $st->execute([$slug]);
    return $st->fetch() ?: null;
}

function bacaan_by_id(int $id): ?array
{
    $st = db()->prepare('SELECT b.*, (SELECT COUNT(*) FROM ayat a WHERE a.bacaan_id = b.id) AS jumlah_ayat
                         FROM bacaan b WHERE b.id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

/** Seluruh ayat sebuah bacaan teks (urut nomor); kosong bila bacaan berupa gambar halaman. */
function ayat_list(int $bacaanId): array
{
    $st = db()->prepare('SELECT nomor, judul, arab, latin, arti, sumber, catatan FROM ayat WHERE bacaan_id = ? ORDER BY nomor');
    $st->execute([$bacaanId]);
    return $st->fetchAll();
}

/** Benar bila bacaan berisi teks per ayat (mis. Surat Yaasin), bukan gambar halaman PDF. */
function bacaan_teks(int $bacaanId): bool
{
    $st = db()->prepare('SELECT COUNT(*) FROM ayat WHERE bacaan_id = ?');
    $st->execute([$bacaanId]);
    return (int)$st->fetchColumn() > 0;
}

/**
 * Benar bila bacaan BELUM punya isi sama sekali (tanpa gambar halaman & tanpa ayat).
 * Dipakai bersama `bacaan_tahap()`; jangan menulis pemeriksaan ini sendiri di halaman.
 */
function bacaan_tanpa_isi(array $bacaan): bool
{
    return (int)($bacaan['jumlah_halaman'] ?? 0) === 0 && (int)($bacaan['jumlah_ayat'] ?? 0) === 0;
}

/**
 * Benar bila bacaan sengaja disiapkan sebagai "rencana" (skema v15, kolom `bacaan.tahap`):
 * judulnya sudah terdaftar & tampil di daftar kategori, tetapi isinya belum dikembangkan
 * (permintaan pemilik: "Setiap bagian kosongkan dulu sampai ada pengembangan isi selanjutnya").
 * Halaman bacaan untuk baris seperti ini menampilkan "Masih dalam tahap pengembangan".
 */
function bacaan_tahap(array $bacaan): bool
{
    return (int)($bacaan['tahap'] ?? 0) === 1 && bacaan_tanpa_isi($bacaan);
}

/**
 * Sebutan isi bacaan teks: "ayat" untuk surat (Surat Yaasin & surah pada kategori Surat
 * Pilihan), "bagian" untuk rangkaian berjudul (kolom `ayat.judul`), atau "doa" untuk
 * kelompok doa (kategori `doa` / `doa-dzikir`, lihat inc/doa.php). Dipakai halaman publik
 * maupun panel admin supaya kata yang tercetak selalu sama.
 */
function bacaan_sebutan(int $bacaanId): string
{
    $st = db()->prepare("SELECT k.slug AS kategori,
                                (SELECT COUNT(*) FROM ayat a WHERE a.bacaan_id = b.id AND a.judul <> '') AS berjudul
                         FROM bacaan b LEFT JOIN kategori k ON k.id = b.kategori_id WHERE b.id = ?");
    $st->execute([$bacaanId]);
    $baris = $st->fetch();
    $st->closeCursor();
    if (!$baris) {
        return 'ayat';
    }
    $slugDoa = defined('DOA_KATEGORI')
        ? [DOA_KATEGORI, DOA_KATEGORI_CADANGAN]
        : ['doa', 'doa-dzikir'];
    if (in_array((string)($baris['kategori'] ?? ''), $slugDoa, true)) {
        return 'doa';
    }
    return (int)$baris['berjudul'] > 0 ? 'bagian' : 'ayat';
}

function bacaan_halaman(int $bacaanId): array
{
    $st = db()->prepare('SELECT nomor, url, lebar, tinggi FROM halaman WHERE bacaan_id = ? ORDER BY nomor');
    $st->execute([$bacaanId]);
    return $st->fetchAll();
}

function bacaan_lain(int $kategoriId, int $kecuali, int $batas = 4): array
{
    $st = db()->prepare('SELECT b.judul, b.slug, b.jumlah_halaman,
                                (SELECT url FROM halaman h WHERE h.bacaan_id = b.id ORDER BY h.nomor LIMIT 1) AS sampul
                         FROM bacaan b
                         WHERE b.tampil = 1 AND b.selesai = 1 AND b.tahap = 0 AND b.id <> ?
                           AND (? = 0 OR b.kategori_id = ?)
                         ORDER BY b.urutan, b.judul LIMIT ' . (int)$batas);
    $st->execute([$kecuali, $kategoriId, $kategoriId]);
    return $st->fetchAll();
}

function bacaan_tambah_dibaca(int $id): void
{
    $st = db()->prepare('UPDATE bacaan SET dibaca = dibaca + 1 WHERE id = ?');
    $st->execute([$id]);
}

/* ------------------------------------------------------- Unggah ke media proxy */

/**
 * Kirim berkas ke proxy media platform (server-side). Bila token belum tersedia
 * (mis. saat pengembangan lokal) atau proxy gagal, berkas disimpan di folder
 * berkas/ aplikasi dan URL relatifnya dikembalikan.
 *
 * Catatan: ekstensi curl TIDAK selalu tersedia di runtime ini, jadi dipakai
 * cadangan HTTP stream (file_get_contents + stream context).
 *
 * @return array{url:string, lokal:bool, pesan:string}
 */
function media_upload(string $path, string $nama, string $mime = 'application/octet-stream'): array
{
    $token = '';
    if (is_file(MEDIA_TOKEN_FILE)) {
        $token = trim((string)@file_get_contents(MEDIA_TOKEN_FILE));
    }

    if ($token !== '') {
        $hasil = media_kirim_proxy($token, $path, $nama, $mime);
        if ($hasil['ok']) {
            return ['url' => $hasil['url'], 'lokal' => false, 'pesan' => ''];
        }
        $simpan = media_simpan_lokal($path, $nama);
        return [
            'url'   => $simpan,
            'lokal' => true,
            'pesan' => 'Proxy media gagal (' . $hasil['pesan'] . '), berkas disimpan di folder aplikasi.',
        ];
    }

    return ['url' => media_simpan_lokal($path, $nama), 'lokal' => true, 'pesan' => 'Token media belum tersedia, berkas disimpan di folder aplikasi.'];
}

/**
 * Kirim body baku ke proxy media. curl diutamakan; bila tidak ada, HTTP stream.
 * Kontrak platform: body MENTAH dengan Content-Type application/octet-stream
 * (bukan multipart) — jenis berkas dikenali proxy dari ekstensi pada ?filename=.
 *
 * @return array{ok:bool, url:string, pesan:string}
 */
function media_kirim_proxy(string $token, string $path, string $nama, string $mime): array
{
    $alamat = MEDIA_UPLOAD_URL . '?filename=' . rawurlencode($nama);
    $ukuran = (int)@filesize($path);
    if ($ukuran <= 0) {
        return ['ok' => false, 'url' => '', 'pesan' => 'berkas kosong'];
    }

    if (function_exists('curl_init')) {
        $ch = curl_init($alamat);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => file_get_contents($path),
            CURLOPT_HTTPHEADER     => ['X-App-Media-Token: ' . $token, 'Content-Type: application/octet-stream', 'Expect:'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 300,
        ]);
        $jawab = curl_exec($ch);
        $kode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $galat = (string)curl_error($ch);
        curl_close($ch);
        return media_baca_jawaban(is_string($jawab) ? $jawab : '', $kode, $galat);
    }

    if (!filter_var(ini_get('allow_url_fopen'), FILTER_VALIDATE_BOOLEAN)) {
        return ['ok' => false, 'url' => '', 'pesan' => 'curl & allow_url_fopen tidak tersedia'];
    }

    $isi = @file_get_contents($path);
    if (!is_string($isi) || $isi === '') {
        return ['ok' => false, 'url' => '', 'pesan' => 'berkas tidak terbaca'];
    }
    $konteks = stream_context_create([
        'http' => [
            'method'        => 'POST',
            'header'        => "X-App-Media-Token: {$token}\r\nContent-Type: application/octet-stream\r\nContent-Length: " . strlen($isi) . "\r\nConnection: close\r\n",
            'content'       => $isi,
            'timeout'       => 300,
            'ignore_errors' => true,
        ],
    ]);
    $jawab = @file_get_contents($alamat, false, $konteks);
    $kode = 0;
    $galat = $jawab === false ? 'permintaan HTTP gagal' : '';
    foreach ($http_response_header ?? [] as $baris) {
        if (preg_match('#^HTTP/\S+\s+(\d{3})#', $baris, $m)) {
            $kode = (int)$m[1];
        }
    }
    return media_baca_jawaban(is_string($jawab) ? $jawab : '', $kode, $galat);
}

/** @return array{ok:bool, url:string, pesan:string} */
function media_baca_jawaban(string $jawab, int $kode, string $galat = ''): array
{
    $data = $jawab !== '' ? json_decode($jawab, true) : null;
    if ($kode === 200 && is_array($data) && !empty($data['ok']) && !empty($data['url'])) {
        return ['ok' => true, 'url' => (string)$data['url'], 'pesan' => ''];
    }
    $pesan = is_array($data) && isset($data['message']) ? (string)$data['message'] : ('HTTP ' . $kode . ($galat !== '' ? ' — ' . $galat : ''));
    return ['ok' => false, 'url' => '', 'pesan' => $pesan];
}

/** Cadangan: simpan berkas di berkas/ aplikasi, kembalikan URL relatif. */
function media_simpan_lokal(string $path, string $nama): string
{
    if (!is_dir(BERKAS_DIR)) {
        @mkdir(BERKAS_DIR, 0775, true);
    }
    $ext = strtolower(pathinfo($nama, PATHINFO_EXTENSION));
    $ext = preg_replace('/[^a-z0-9]/', '', $ext) ?: 'bin';
    $dasar = substr(slug_buat(pathinfo($nama, PATHINFO_FILENAME)), 0, 40);
    $berkas = $dasar . '-' . bin2hex(random_bytes(5)) . '.' . $ext;
    if (!@copy($path, BERKAS_DIR . '/' . $berkas)) {
        throw new RuntimeException('Berkas tidak dapat disimpan.');
    }
    return 'berkas/' . $berkas;
}

/** Hapus salinan berkas lokal (bila URL-nya relatif ke folder berkas/). */
function media_hapus_lokal(string $url): void
{
    if (str_starts_with($url, 'berkas/')) {
        @unlink(APP_DIR . '/' . $url);
    }
}

/**
 * URL untuk ditampilkan di HTML. URL CDN dipakai apa adanya, URL relatif
 * (berkas/…) tetap relatif supaya portabel di domain sendiri.
 */
function url_tampil(string $url): string
{
    return $url;
}
