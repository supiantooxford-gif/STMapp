<?php
/**
 * STM App — Sirojuth Tholibiin Mootilango Application
 * Konfigurasi dasar aplikasi.
 */

define('APP_NAME', 'STM App');
define('APP_SUB', 'Sirojuth Tholibiin Mootilango Application');
define('APP_VERSION', '1.11.3');
define('SCHEMA_VERSION', 15);

/** Teks bawaan halaman depan (dapat diubah di Pengaturan Tampilan). */
define('SUBJUDUL_BAWAAN', 'Aplikasi Sirojuth Tholibiin Mootilango');
define('SLOGAN_BAWAAN', 'Belajar, Mengamalkan, Menuju Pribadi Muslim yang Lebih Baik');
define('MOTO_FITUR_BAWAAN', 'Amaliyah Mudah, Ibadah Lebih Sempurna');

/** Teks kredit bawaan pada kaki halaman (dapat diubah di Pengaturan Tampilan). */
define('KREDIT_BAWAAN', 'Dikembangkan oleh Santrine Sirojuth Tholibiin Sidomukti Mootilango');

/** Butir teks bagian "Tentang Aplikasi" (satu baris = satu butir; dapat diubah Super Admin). */
define('TENTANG_TEKS_BAWAAN', "Bacaan diunggah dan dirapikan oleh Super Admin lembaga.\nHalaman tampil seperti aslinya, dapat diperbesar dan digulir.\nDapat dibuka kapan saja dari ponsel maupun komputer.");

define('APP_DIR', dirname(__DIR__));
define('DATA_DIR', APP_DIR . '/data');
define('DB_FILE', DATA_DIR . '/stm.sqlite');
define('PDF_DIR', DATA_DIR . '/pdf');
define('TMP_DIR', DATA_DIR . '/tmp');
define('BERKAS_DIR', APP_DIR . '/berkas');

/** Batas unggah PDF (byte). Proxy media platform menerima dokumen maksimum 50 MB. */
define('UNGGAH_PDF_MAKS', 30 * 1024 * 1024);
/** Batas unggah gambar (logo) byte. */
define('UNGGAH_GAMBAR_MAKS', 4 * 1024 * 1024);

/** Resolusi gambar halaman (dpi) per tingkat mutu. */
define('MUTU_DPI', ['standar' => 150, 'tinggi' => 200, 'sangat' => 250]);
define('MUTU_KUALITAS_JPEG', 86);
/** Jumlah halaman yang diproses tiap permintaan (dipanggil berulang oleh panel admin). */
define('PROSES_PER_MINTA', 3);

/** Alamat proxy media platform (server-side saja). */
/* Alamat & token dapat diarahkan lewat variabel lingkungan khusus pengujian. */
define('MEDIA_UPLOAD_URL', getenv('STM_MEDIA_URL') ?: 'http://127.0.0.1:4310/api/app-media/upload');
define('MEDIA_TOKEN_FILE', getenv('STM_MEDIA_TOKEN_FILE') ?: APP_DIR . '/.vibecoder-media-token');

/** Ikon kategori yang tersedia (dipakai pemilih ikon di panel admin). */
const IKON_KATEGORI = [
    'kitab'   => 'Kitab / Mushaf',
    'tasbih'  => 'Tasbih / Dzikir',
    'tangan'  => 'Doa (tangan menengadah)',
    'masjid'  => 'Masjid / Maulid',
    'bulan'   => 'Bulan / Malam',
    'bintang' => 'Bintang / Sholawat',
    'surat'   => 'Lembaran / Surat',
    'hati'    => 'Hati / Renungan',
];
