<?php
/**
 * Basis data STM App: pembuka koneksi, skema, dan penyemaian awal.
 * Aturan workspace: SATU transaksi BEGIN IMMEDIATE untuk schema/seed, WAL + busy_timeout.
 */

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    foreach ([DATA_DIR, PDF_DIR, TMP_DIR, BERKAS_DIR] as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
    }

    $pdo = new PDO('sqlite:' . DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA busy_timeout = 5000');
    $pdo->exec('PRAGMA journal_mode = WAL');
    $pdo->exec('PRAGMA synchronous = NORMAL');
    $pdo->exec('PRAGMA foreign_keys = ON');

    ensure_schema($pdo);

    return $pdo;
}

/** Daftar tabel & kolom wajib — dipakai untuk mendeteksi skema yang belum lengkap. */
function schema_wajib(): array
{
    return [
        'tabel' => ['users', 'kategori', 'bacaan', 'halaman', 'ayat', 'surah', 'surah_ayat', 'app_pengaturan', 'log_admin'],
        'kolom' => [
            'users'          => ['id', 'nama', 'username', 'sandi', 'role', 'aktif', 'dibuat'],
            'kategori'       => ['id', 'nama', 'slug', 'ikon', 'ikon_gambar', 'keterangan', 'urutan', 'aktif'],
            'bacaan'         => ['id', 'kategori_id', 'judul', 'slug', 'keterangan', 'pdf_url', 'pdf_nama',
                                 'jumlah_halaman', 'halaman_siap', 'selesai', 'urutan', 'tampil', 'tahap',
                                 'dibaca', 'dibuat', 'diubah'],
            'halaman'        => ['id', 'bacaan_id', 'nomor', 'url', 'lebar', 'tinggi', 'ukuran'],
            'ayat'           => ['id', 'bacaan_id', 'nomor', 'arab', 'latin', 'arti', 'judul', 'sumber', 'catatan'],
            'surah'          => ['nomor', 'nama', 'nama_latin', 'arti', 'tempat_turun', 'jumlah_ayat'],
            'surah_ayat'     => ['surah_nomor', 'nomor', 'arab', 'latin', 'arti'],
            'app_pengaturan' => ['kunci', 'nilai'],
            'log_admin'      => ['id', 'user_id', 'nama', 'aksi', 'keterangan', 'waktu'],
        ],
    ];
}

function ensure_schema(PDO $pdo): void
{
    // Penanda: skema sudah lengkap → tidak ada yang perlu dikerjakan.
    $penanda = DATA_DIR . '/.schema_ok';
    $versiPenanda = is_file($penanda) ? (int)trim((string)file_get_contents($penanda)) : 0;
    if ($versiPenanda >= SCHEMA_VERSION && schema_lengkap($pdo)) {
        return;
    }

    $pdo->exec('BEGIN IMMEDIATE');
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nama TEXT NOT NULL DEFAULT '',
            username TEXT NOT NULL UNIQUE,
            sandi TEXT NOT NULL DEFAULT '',
            role TEXT NOT NULL DEFAULT 'super',
            aktif INTEGER NOT NULL DEFAULT 1,
            dibuat TEXT NOT NULL DEFAULT ''
        )");

        $pdo->exec("CREATE TABLE IF NOT EXISTS kategori (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nama TEXT NOT NULL DEFAULT '',
            slug TEXT NOT NULL UNIQUE,
            ikon TEXT NOT NULL DEFAULT 'kitab',
            ikon_gambar TEXT NOT NULL DEFAULT '',
            keterangan TEXT NOT NULL DEFAULT '',
            urutan INTEGER NOT NULL DEFAULT 0,
            aktif INTEGER NOT NULL DEFAULT 1
        )");
        // Sejak skema v13: ikon kategori boleh berupa GAMBAR UNGGahan Super Admin
        // (`ikon_gambar` = URL CDN) di samping ikon bawaan (`ikon` = kunci di IKON_KATEGORI).
        // Ditambahkan SEBELUM ada prepared statement pada tabel `kategori`.
        db_tambah_kolom($pdo, 'kategori', 'ikon_gambar', "TEXT NOT NULL DEFAULT ''");

        $pdo->exec("CREATE TABLE IF NOT EXISTS bacaan (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            kategori_id INTEGER NOT NULL DEFAULT 0,
            judul TEXT NOT NULL DEFAULT '',
            slug TEXT NOT NULL UNIQUE,
            keterangan TEXT NOT NULL DEFAULT '',
            pdf_url TEXT NOT NULL DEFAULT '',
            pdf_nama TEXT NOT NULL DEFAULT '',
            jumlah_halaman INTEGER NOT NULL DEFAULT 0,
            halaman_siap INTEGER NOT NULL DEFAULT 0,
            selesai INTEGER NOT NULL DEFAULT 0,
            urutan INTEGER NOT NULL DEFAULT 0,
            tampil INTEGER NOT NULL DEFAULT 1,
            tahap INTEGER NOT NULL DEFAULT 0,
            dibaca INTEGER NOT NULL DEFAULT 0,
            dibuat TEXT NOT NULL DEFAULT '',
            diubah TEXT NOT NULL DEFAULT ''
        )");
        // Skema v15: penanda bacaan "rencana" — judul sudah terdaftar tetapi isinya belum
        // dikembangkan. Ditambahkan TEPAT setelah CREATE TABLE bacaan (sebelum ada prepared
        // statement pada tabel ini, kalau tidak SQLite menolak "database table is locked").
        db_tambah_kolom($pdo, 'bacaan', 'tahap', 'INTEGER NOT NULL DEFAULT 0');

        $pdo->exec("CREATE TABLE IF NOT EXISTS halaman (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            bacaan_id INTEGER NOT NULL DEFAULT 0,
            nomor INTEGER NOT NULL DEFAULT 0,
            url TEXT NOT NULL DEFAULT '',
            lebar INTEGER NOT NULL DEFAULT 0,
            tinggi INTEGER NOT NULL DEFAULT 0,
            ukuran INTEGER NOT NULL DEFAULT 0,
            UNIQUE (bacaan_id, nomor)
        )");
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_halaman_bacaan ON halaman (bacaan_id, nomor)');

        // Sejak skema v7: bacaan boleh berisi TEKS per ayat (Surat Yaasin) — bukan hanya
        // gambar halaman PDF. Satu baris = satu ayat pada satu bacaan.
        // Sejak skema v9: tiap baris boleh punya JUDUL BAGIAN (dipakai bacaan Tahlil, yang
        // dibaca sebagai rangkaian bagian: Al-Fatihah, Ayat Kursi, Tahlil, Doa Arwah, …).
        // Sejak skema v11: tiap baris boleh menyimpan SUMBER (kitab/nomor hadits atau ayat
        // Al-Qur'an) dan CATATAN pemakaian — dipakai kelompok doa (inc/doa.php).
        $pdo->exec("CREATE TABLE IF NOT EXISTS ayat (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            bacaan_id INTEGER NOT NULL DEFAULT 0,
            nomor INTEGER NOT NULL DEFAULT 0,
            judul TEXT NOT NULL DEFAULT '',
            arab TEXT NOT NULL DEFAULT '',
            latin TEXT NOT NULL DEFAULT '',
            arti TEXT NOT NULL DEFAULT '',
            sumber TEXT NOT NULL DEFAULT '',
            catatan TEXT NOT NULL DEFAULT '',
            UNIQUE (bacaan_id, nomor)
        )");
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_ayat_bacaan ON ayat (bacaan_id, nomor)');
        // Basis data lama (skema < v9) belum punya kolom judul — ditambahkan di sini, SEBELUM
        // ada prepared statement pada tabel `ayat`, supaya tidak bentrok kunci tabel.
        db_tambah_kolom($pdo, 'ayat', 'judul', "TEXT NOT NULL DEFAULT ''");
        db_tambah_kolom($pdo, 'ayat', 'sumber', "TEXT NOT NULL DEFAULT ''");
        db_tambah_kolom($pdo, 'ayat', 'catatan', "TEXT NOT NULL DEFAULT ''");

        // Sejak skema v8: AL-QUR'AN — 114 surah, tiap surah berisi ayat (Arab, latin, terjemahan).
        $pdo->exec("CREATE TABLE IF NOT EXISTS surah (
            nomor INTEGER PRIMARY KEY,
            nama TEXT NOT NULL DEFAULT '',
            nama_latin TEXT NOT NULL DEFAULT '',
            arti TEXT NOT NULL DEFAULT '',
            tempat_turun TEXT NOT NULL DEFAULT '',
            jumlah_ayat INTEGER NOT NULL DEFAULT 0
        )");
        $pdo->exec("CREATE TABLE IF NOT EXISTS surah_ayat (
            surah_nomor INTEGER NOT NULL DEFAULT 0,
            nomor INTEGER NOT NULL DEFAULT 0,
            arab TEXT NOT NULL DEFAULT '',
            latin TEXT NOT NULL DEFAULT '',
            arti TEXT NOT NULL DEFAULT '',
            UNIQUE (surah_nomor, nomor)
        )");
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_surah_ayat ON surah_ayat (surah_nomor, nomor)');

        $pdo->exec("CREATE TABLE IF NOT EXISTS app_pengaturan (
            kunci TEXT PRIMARY KEY,
            nilai TEXT NOT NULL DEFAULT ''
        )");

        $pdo->exec("CREATE TABLE IF NOT EXISTS log_admin (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL DEFAULT 0,
            nama TEXT NOT NULL DEFAULT '',
            aksi TEXT NOT NULL DEFAULT '',
            keterangan TEXT NOT NULL DEFAULT '',
            waktu TEXT NOT NULL DEFAULT ''
        )");

        // --- Penyemaian awal (idempoten) ---
        $jmlUser = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
        if ($jmlUser === 0) {
            $st = $pdo->prepare('INSERT INTO users (nama, username, sandi, role, aktif, dibuat) VALUES (?,?,?,?,1,?)');
            $st->execute([
                'Super Admin',
                'admin',
                password_hash('admin123', PASSWORD_DEFAULT),
                'super',
                date('Y-m-d H:i:s'),
            ]);
        }

        $jmlKategori = (int)$pdo->query('SELECT COUNT(*) FROM kategori')->fetchColumn();
        if ($jmlKategori === 0) {
            $bawaan = [
                ['Surat Yaasin', 'surat-yaasin', 'kitab', 'Surat Yaasin dan doa setelah membacanya.', 1],
                ['Tahlil', 'tahlil', 'tasbih', 'Rangkaian tahlil beserta doa arwah.', 2],
                ['Doa & Dzikir', 'doa-dzikir', 'tangan', 'Kumpulan doa harian dan dzikir.', 3],
                ['Istighosah', 'istighosah', 'bulan', 'Bacaan istighosah dan doa bersama.', 4],
                // Sejak skema v15 Maulid & Sholawat (juga Ratib & Hizib) berdiri sendiri-sendiri,
                // sama seperti struktur data pemilik di aplikasi live.
                ['Maulid', 'maulid', 'bintang', 'Maulid Diba\'i, Barzanji, Simthud Durar, dan lainnya.', 5],
                ['Sholawat', 'sholawat', 'bintang', 'Kumpulan sholawat yang biasa dibaca di majelis.', 6],
                ['Ratib', 'ratib', 'hati', 'Ratib Al-Haddad, Ratib Al-Athos, dan lainnya', 7],
                ['Hizib', 'hizib', 'kitab', 'Hizib Sakran, Hizib Autad dan lainnya', 8],
                ['Surat Pilihan', 'surat-pilihan', 'surat', 'Al-Kahfi, Ar-Rahman, Al-Waqi\'ah, dan lainnya.', 9],
                ['Bacaan Lainnya', 'lainnya', 'masjid', 'Bacaan lain yang dihimpun lembaga.', 10],
            ];
            $st = $pdo->prepare('INSERT INTO kategori (nama, slug, ikon, keterangan, urutan, aktif) VALUES (?,?,?,?,?,1)');
            foreach ($bawaan as $b) {
                $st->execute($b);
            }
        }

        $bawaanSetelan = [
            'app_nama'       => 'STM App',
            'app_slogan'     => 'Kumpulan bacaan amaliyah',
            'app_subjudul'   => 'Aplikasi Sirojuth Tholibiin Mootilango',
            'slogan_beranda' => 'Belajar, Mengamalkan, Menuju Pribadi Muslim yang Lebih Baik',
            'moto_fitur'     => 'Amaliyah Mudah, Ibadah Lebih Sempurna',
            'lembaga_nama'   => 'Ponpes Sirojuth Tholibiin Sidomukti Mootilango',
            'lembaga_alamat' => '',
            'beranda_judul'  => 'Bacaan yang mudah dibuka, kapan pun dibutuhkan',
            'beranda_teks'   => 'Kumpulan Yaasin, Tahlil, doa, dan bacaan lainnya dalam tampilan halaman yang jernih — dapat diperbesar, digulir, dan dibaca dari ponsel maupun komputer.',
            'footer_teks'    => 'Semoga menjadi amal jariyah bagi para pembaca dan penyusunnya.',
            'kredit_teks'    => 'Dikembangkan oleh Santrine Sirojuth Tholibiin Sidomukti Mootilango',
            'wa_admin'       => '',
            'logo_url'       => '',
            'peta_embed'     => '',
            'tentang_teks'   => TENTANG_TEKS_BAWAAN,
            'mutu_halaman'   => 'tinggi',
        ];
        $st = $pdo->prepare('INSERT OR IGNORE INTO app_pengaturan (kunci, nilai) VALUES (?,?)');
        foreach ($bawaanSetelan as $k => $v) {
            $st->execute([$k, $v]);
        }

        // --- Migrasi v2: penyesuaian teks identitas (hanya bila nilainya MASIH bawaan lama,
        //     sehingga perubahan yang sudah dibuat pemilik lewat panel tidak ditimpa) ---
        $gantiTeks = [
            ['app_slogan', 'Kumpulan bacaan Sirojuth Tholibiin Mootilango', 'Kumpulan bacaan amaliyah'],
            ['lembaga_nama', 'Pondok Pesantren Sirojuth Tholibiin Mootilango', 'Pondok Pesantren Sirojuth Tholibiin Sidomukti Mootilango'],
        ];
        $stGanti = $pdo->prepare('UPDATE app_pengaturan SET nilai = ? WHERE kunci = ? AND nilai = ?');
        foreach ($gantiTeks as $g) {
            $stGanti->execute([$g[2], $g[0], $g[1]]);
        }

        // --- Migrasi v3: penyebutan lembaga disingkat "Ponpes" + perbaikan nama "Santrine".
        //     Sama seperti v2: hanya bila nilainya MASIH sama dengan teks lama, supaya
        //     suntingan pemilik lewat panel tidak tertimpa. ---
        $stGanti->execute(['Ponpes Sirojuth Tholibiin Sidomukti Mootilango', 'lembaga_nama',
                           'Pondok Pesantren Sirojuth Tholibiin Sidomukti Mootilango']);
        $stGanti->execute(['Dikembangkan oleh Santrine Sirojuth Tholibiin Sidomukti Mootilango', 'kredit_teks',
                           'Dikembangkan oleh Santine Sirojuth Tholibiin Sidomukti Mootilango']);

        // --- Migrasi v4: halaman depan gaya aplikasi (bilah atas + menu + kisi ikon). ---
        $stTambah = $pdo->prepare('INSERT OR IGNORE INTO app_pengaturan (kunci, nilai) VALUES (?,?)');
        foreach ([
            'app_subjudul'   => 'Aplikasi Sirojuth Tholibiin Mootilango',
            'slogan_beranda' => 'Belajar, Mengamalkan, Menuju Pribadi Muslim yang Lebih Baik',
            'moto_fitur'     => 'Amaliyah Mudah, Ibadah Lebih Sempurna',
        ] as $k => $v) {
            $stTambah->execute([$k, $v]);
        }

        // --- Migrasi v5: peta lokasi bagian Tentang Aplikasi (setelan kunci/nilai, tanpa
        //     perubahan tabel). Nilai bawaan kosong ⇒ peta dibuat otomatis dari Alamat Lembaga. ---
        $stTambah->execute(['peta_embed', '']);

        // --- Migrasi v6: butir teks bagian Tentang Aplikasi DIISI Super Admin
        //     (sebelumnya tiga butir ditulis mati di halaman). Satu baris = satu butir. ---
        $stTambah->execute(['tentang_teks', TENTANG_TEKS_BAWAAN]);

        // --- Migrasi v7: bacaan boleh berisi TEKS PER AYAT (bukan hanya gambar halaman PDF).
        //     Surat Yaasin dibuat sekali di kategori "Surat Yaasin" lalu 83 ayatnya disemai
        //     idempoten (INSERT OR IGNORE) sehingga suntingan pemilik tidak ditimpa. ---
        require_once __DIR__ . '/data_yaasin.php';

        $stKategori = $pdo->prepare('SELECT id FROM kategori WHERE slug = ?');
        $stKategori->execute(['surat-yaasin']);
        $kategoriYaasin = (int)($stKategori->fetchColumn() ?: 0);

        $stCariBacaan = $pdo->prepare('SELECT id FROM bacaan WHERE slug = ?');
        $stCariBacaan->execute(['surat-yaasin']);
        $bacaanYaasin = (int)($stCariBacaan->fetchColumn() ?: 0);
        if ($bacaanYaasin === 0) {
            $sekarangYaasin = date('Y-m-d H:i:s');
            $stBacaanBaru = $pdo->prepare('INSERT INTO bacaan (kategori_id, judul, slug, keterangan, jumlah_halaman,
                                           halaman_siap, selesai, urutan, tampil, dibuat, diubah)
                                           VALUES (?,?,?,?,0,0,1,0,1,?,?)');
            $stBacaanBaru->execute([$kategoriYaasin, 'Surat Yaasin', 'surat-yaasin',
                'Surat Yaasin 83 ayat: teks Arab berharakat, tulisan latin, dan terjemahan.', $sekarangYaasin, $sekarangYaasin]);
            $bacaanYaasin = (int)$pdo->lastInsertId();
        }
        $stAyat = $pdo->prepare('INSERT OR IGNORE INTO ayat (bacaan_id, nomor, arab, latin, arti) VALUES (?,?,?,?,?)');
        foreach (YAASIN_AYAT as $a) {
            $stAyat->execute([$bacaanYaasin, (int)$a['nomor'], (string)$a['arab'], (string)$a['latin'], (string)$a['arti']]);
        }

        // --- Migrasi v8: AL-QUR'AN 114 SURAH lengkap (Arab + latin + terjemahan).
        //     Data dari inc/data/quran.json (6236 ayat). Penyemaian idempoten (INSERT OR IGNORE)
        //     sehingga suntingan/penambahan data tidak pernah tertimpa saat migrasi terulang. ---
        $pdo->exec("INSERT OR IGNORE INTO kategori (nama, slug, ikon, keterangan, urutan, aktif)
                    VALUES ('Al-Qur''an', 'al-qur-an', 'kitab', 'Al-Qur''an 114 surah lengkap dengan terjemahan.', 0, 1)");
        quran_semai($pdo);

        // --- Migrasi v10: kategori "Surat Pilihan" DIISI tujuh surah pilihan
        //     (Al-Mulk, Al-Waqi'ah, Al-Kahfi, As-Sajdah, Al-Insan, Ar-Rahman, Luqman).
        //     Tiap surah menjadi satu bacaan; ayatnya diambil APA ADANYA dari
        //     inc/data/quran.json lewat surat_pilihan_semai() — bukan diketik ulang. ---
        require_once __DIR__ . '/surat_pilihan.php';
        surat_pilihan_semai($pdo);

        // --- Migrasi v11: kategori DOA diisi 12 kelompok doa (Doa Harian, Rezeki, Tolak Bala,
        //     Kesehatan, Perjalanan, Ilmu, Waktu Tertentu, Kualitas Diri, Pernikahan, Hamil &
        //     Persalinan, Para Nabi, dan Kematian) — permintaan pemilik. Tiap kelompok = satu
        //     bacaan, tiap doa = satu baris `ayat` (judul + Arab + latin + arti + sumber +
        //     catatan). Isinya di `inc/data_doa.php`, dihasilkan `stm_buat_data_doa.php`.
        //     Penyemaian idempoten (INSERT OR IGNORE) ⇒ suntingan/penghapusan oleh pemilik
        //     lewat panel TIDAK dihidupkan lagi saat migrasi terulang. ---
        require_once __DIR__ . '/doa.php';
        doa_semai($pdo);

        // --- Migrasi v12: keterangan kelompok doa dirapikan (dulu "N doa · Arab, latin, dan
        //     terjemahan." sehingga kata "N doa" tercetak dua kali pada kartu kategori).
        //     Hanya baris yang isinya masih sama dengan teks bawaan v11 yang diubah. ---
        doa_perbaiki_keterangan($pdo);

        // --- Migrasi v13: ISI bacaan Istighotsah DIHAPUS (permintaan pemilik: "Pada
        //     istighotsah isi hapus dulu"). Kategori "Istighosah" TETAP ADA sehingga
        //     halamannya menampilkan "Masih dalam tahap pengembangan" sampai pemilik
        //     mengunggah lagi. Dijaga penanda `istighotsah_dihapus` supaya migrasi yang
        //     terulang (mis. penanda .schema_ok hilang) TIDAK menghapus unggahan baru. ---
        istighotsah_hapus($pdo);

        // --- Migrasi v10: ISI bacaan Tahlil DIHAPUS (permintaan pemilik: "Pada bagian
        //     Tahlil hapus isinya, karena masih belum sesuai"). Kategori "Tahlil" tetap
        //     ada (buatan pemilik sejak instalasi awal) dan bisa diisi lagi lewat panel.
        //     Isinya dulu disemai migrasi v9 dari inc/data_tahlil.php — penyemaian itu
        //     sudah DIHAPUS, jadi Tahlil tidak akan terisi sendiri lagi. ---
        tahlil_hapus($pdo);

        // --- Migrasi v15: kategori MAULID & SHOLAWAT diisi DAFTAR JUDULNYA lebih dulu
        //     (permintaan pemilik), isi tiap bacaan SENGAJA dikosongkan sampai pengembangan
        //     berikutnya. Tiap judul = satu baris `bacaan` dengan penanda `tahap = 1`
        //     sehingga tetap tampil di daftar & halaman bacaan menampilkan
        //     "Masih dalam tahap pengembangan". Penyemaian dijaga penanda
        //     `maulid_sholawat_daftar_disemai` (hanya sekali). ---
        require_once __DIR__ . '/maulid_sholawat.php';
        maulid_sholawat_semai($pdo);

        // Kategori "Kalender Hijriyah" dipastikan ada sejak instalasi awal supaya kalender
        // punya jalan masuk dari halaman depan & bilah sisi (isinya: inc/hijriyah.php +
        // inc/kalender.php). INSERT OR IGNORE: data pemilik yang sudah ada tidak diubah.
        $pdo->exec("INSERT OR IGNORE INTO kategori (nama, slug, ikon, keterangan, urutan, aktif)
                    VALUES ('Kalender Hijriyah', 'kalender-hijriyah', 'bulan',
                            'Kalender Hijriah Indonesia: kisi bulanan, tanggal hari ini, dan hari besar Islam.', 9, 1)");

        @file_put_contents($penanda, (string)SCHEMA_VERSION);
        $pdo->exec('COMMIT');
    } catch (Throwable $ex) {
        $pdo->exec('ROLLBACK');
        throw $ex;
    }
}

/**
 * Data Al-Qur'an dari berkas inc/data/quran.json (114 surah, 6236 ayat).
 * Dibaca sekali per permintaan.
 */
function quran_data(): ?array
{
    static $data = null;
    static $sudahBaca = false;
    if ($sudahBaca) {
        return $data;
    }
    $sudahBaca = true;
    $berkas = __DIR__ . '/data/quran.json';
    if (!is_file($berkas)) {
        return $data = null;
    }
    $isi = json_decode((string)@file_get_contents($berkas), true);
    return $data = (is_array($isi) && !empty($isi['surah']) && !empty($isi['ayat'])) ? $isi : null;
}

/**
 * Semai 114 surah + seluruh ayatnya (idempoten). TIDAK membuka transaksi sendiri —
 * pemanggil yang mengelola (ensure_schema memakai satu BEGIN IMMEDIATE).
 */
function quran_semai(PDO $pdo): int
{
    $data = quran_data();
    if ($data === null) {
        return 0;
    }
    $surah = $pdo->prepare('INSERT OR IGNORE INTO surah (nomor, nama, nama_latin, arti, tempat_turun, jumlah_ayat)
                            VALUES (?,?,?,?,?,?)');
    foreach ($data['surah'] as $s) {
        $surah->execute([(int)$s['nomor'], (string)$s['nama'], (string)$s['nama_latin'],
                         (string)$s['arti'], (string)$s['tempat_turun'], (int)$s['jumlah_ayat']]);
    }
    $ayat = $pdo->prepare('INSERT OR IGNORE INTO surah_ayat (surah_nomor, nomor, arab, latin, arti) VALUES (?,?,?,?,?)');
    $jumlah = 0;
    foreach ($data['ayat'] as $nomorSurah => $daftar) {
        foreach ($daftar as $a) {
            $ayat->execute([(int)$nomorSurah, (int)$a[0], (string)$a[1], (string)$a[2], (string)$a[3]]);
            $jumlah++;
        }
    }
    return $jumlah;
}

/**
 * Tambah satu kolom bila belum ada. SQLite tidak punya `ALTER TABLE … IF NOT EXISTS`, jadi
 * keberadaannya diperiksa lewat `PRAGMA table_info` lebih dahulu.
 *
 * 🚨 Panggil SEBELUM tabel itu dipakai prepared statement — mengubah struktur tabel saat masih
 * ada prepared statement terbuka membuat SQLite menolak ("database table is locked").
 */
function db_tambah_kolom(PDO $pdo, string $tabel, string $kolom, string $definisi): void
{
    foreach ($pdo->query('PRAGMA table_info(' . $tabel . ')') as $r) {
        if ((string)$r['name'] === $kolom) {
            return;
        }
    }
    $pdo->exec('ALTER TABLE ' . $tabel . ' ADD COLUMN ' . $kolom . ' ' . $definisi);
}

/**
 * Hapus ISI bacaan Tahlil (permintaan pemilik v1.9.0: isinya belum sesuai).
 *
 * Yang dihapus: seluruh baris `ayat` + `halaman` milik bacaan ber-slug `tahlil`, lalu baris
 * `bacaan`-nya. Kategori "Tahlil" TIDAK dihapus (buatan pemilik, bisa diisi lagi lewat panel).
 * Idempoten: bila bacaan tidak ada, tidak ada yang dikerjakan.
 *
 * 🚨 Penyemaian Tahlil (migrasi v9 + `tahlil_pastikan_terisi()`) sudah DIHAPUS bersama fungsi
 *    ini supaya isinya tidak muncul sendiri lagi setelah pemilik menghapusnya.
 */
function tahlil_hapus(PDO $pdo): void
{
    $st = $pdo->prepare('SELECT id FROM bacaan WHERE slug = ?');
    $st->execute(['tahlil']);
    $id = (int)($st->fetchColumn() ?: 0);
    if ($id === 0) {
        return;
    }
    $st->closeCursor();

    $pdo->prepare('DELETE FROM ayat WHERE bacaan_id = ?')->execute([$id]);
    $pdo->prepare('DELETE FROM halaman WHERE bacaan_id = ?')->execute([$id]);
    $pdo->prepare('DELETE FROM bacaan WHERE id = ?')->execute([$id]);
}

/**
 * Hapus ISI bacaan Istighotsah (permintaan pemilik v1.11.0: "Pada istighotsah isi hapus dulu").
 *
 * Yang dihapus: seluruh baris `ayat` + `halaman` milik bacaan ber-slug `istighotsah`, berkas
 * gambar lokalnya, lalu baris `bacaan`-nya. Kategori "Istighosah" TIDAK dihapus — halamannya
 * akan menampilkan "Masih dalam tahap pengembangan" sampai pemilik mengunggah bacaan baru.
 *
 * 🚨 Dijaga penanda `app_pengaturan.istighotsah_dihapus` supaya penghapusan hanya berjalan
 *    SEKALI: bila penanda `.schema_ok` hilang dan seluruh migrasi terulang, bacaan yang sudah
 *    diunggah pemilik sesudahnya TIDAK ikut terhapus.
 */
const ISTIGHOTSAH_SLUG = 'istighotsah';
const ISTIGHOTSAH_PENANDA = 'istighotsah_dihapus';

function istighotsah_hapus(PDO $pdo): void
{
    $st = $pdo->prepare('SELECT nilai FROM app_pengaturan WHERE kunci = ?');
    $st->execute([ISTIGHOTSAH_PENANDA]);
    $sudah = trim((string)$st->fetchColumn()) === '1';
    $st->closeCursor();
    if ($sudah) {
        return;
    }

    $st = $pdo->prepare('SELECT id FROM bacaan WHERE slug = ?');
    $st->execute([ISTIGHOTSAH_SLUG]);
    $id = (int)($st->fetchColumn() ?: 0);
    $st->closeCursor();

    if ($id > 0) {
        // Berkas gambar halaman yang tersimpan LOKAL ikut dibersihkan (URL CDN tidak dapat
        // dihapus — tidak ada endpoint hapus pada proxy media).
        $halaman = $pdo->prepare('SELECT url FROM halaman WHERE bacaan_id = ?');
        $halaman->execute([$id]);
        foreach ($halaman->fetchAll(PDO::FETCH_COLUMN) as $url) {
            media_hapus_lokal((string)$url);
        }
        $halaman->closeCursor();

        $pdo->prepare('DELETE FROM ayat WHERE bacaan_id = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM halaman WHERE bacaan_id = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM bacaan WHERE id = ?')->execute([$id]);
        pdf_bersihkan_sementara($id);
    }

    $pdo->prepare('INSERT OR REPLACE INTO app_pengaturan (kunci, nilai) VALUES (?, ?)')
        ->execute([ISTIGHOTSAH_PENANDA, '1']);
}

/** Benar bila seluruh tabel & kolom wajib sudah ada. */
function schema_lengkap(PDO $pdo): bool
{
    $wajib = schema_wajib();
    foreach ($wajib['tabel'] as $tabel) {
        $ada = (int)$pdo->query("SELECT COUNT(*) FROM sqlite_master WHERE type='table' AND name=" . $pdo->quote($tabel))->fetchColumn();
        if ($ada === 0) {
            return false;
        }
    }
    foreach ($wajib['kolom'] as $tabel => $kolom) {
        $punya = [];
        foreach ($pdo->query('PRAGMA table_info(' . $tabel . ')') as $r) {
            $punya[] = $r['name'];
        }
        foreach ($kolom as $k) {
            if (!in_array($k, $punya, true)) {
                return false;
            }
        }
    }
    return true;
}
