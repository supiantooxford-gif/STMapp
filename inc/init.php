<?php
/**
 * Titik awal semua halaman STM App.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/pdf.php';
require_once __DIR__ . '/quran.php';
require_once __DIR__ . '/surat_pilihan.php';
require_once __DIR__ . '/doa.php';
require_once __DIR__ . '/maulid_sholawat.php';   // daftar judul Maulid & Sholawat (skema v15)
require_once __DIR__ . '/hijriyah.php';
require_once __DIR__ . '/libur.php';

date_default_timezone_set('Asia/Jakarta');

if (session_status() !== PHP_SESSION_ACTIVE) {
    // Sebagian server belum menyediakan folder sesi bawaan PHP; pakai folder
    // internal aplikasi bila path bawaan tidak dapat ditulis (mencegah warning
    // yang membuat header Location/CSRF gagal terkirim).
    $jalurSesi = (string)session_save_path();
    if ($jalurSesi === '' || !@is_dir($jalurSesi) || !@is_writable($jalurSesi)) {
        $cadangan = DATA_DIR . '/.sesi';
        if (!is_dir($cadangan)) {
            @mkdir($cadangan, 0700, true);
        }
        if (is_dir($cadangan) && is_writable($cadangan)) {
            session_save_path($cadangan);
        }
    }

    $aman = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => $aman,
    ]);
    session_name('stmsesi');
    session_start();
}

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('X-Frame-Options: SAMEORIGIN');

/** Versi aset untuk pengusir cache peramban. */
function aset(string $berkas): string
{
    $jalur = APP_DIR . '/' . $berkas;
    $versi = is_file($jalur) ? (int)filemtime($jalur) : APP_VERSION;
    return $berkas . '?v=' . $versi;
}
