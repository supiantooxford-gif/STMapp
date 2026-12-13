<?php
/**
 * Pipa konversi PDF → gambar halaman.
 *
 * Memakai poppler-utils (pdfinfo + pdftoppm) yang tersedia di server.
 * Setiap halaman dikonversi satu per satu supaya permintaan HTTP tetap pendek
 * (panel admin memanggilnya berulang) dan pekerjaan bisa dilanjutkan bila terputus.
 */

function pdf_bin(string $nama): ?string
{
    static $cache = [];
    if (array_key_exists($nama, $cache)) {
        return $cache[$nama];
    }
    foreach (['/usr/bin/' . $nama, '/usr/local/bin/' . $nama, '/bin/' . $nama] as $jalur) {
        if (is_file($jalur) && is_executable($jalur)) {
            return $cache[$nama] = $jalur;
        }
    }
    if (function_exists('shell_exec')) {
        $ketemu = trim((string)@shell_exec('command -v ' . escapeshellarg($nama) . ' 2>/dev/null'));
        if ($ketemu !== '' && is_executable($ketemu)) {
            return $cache[$nama] = $ketemu;
        }
    }
    return $cache[$nama] = null;
}

/** Benar bila server mampu mengubah PDF menjadi gambar. */
function pdf_siap(): bool
{
    return pdf_bin('pdftoppm') !== null;
}

function pdf_jumlah_halaman(string $berkas): int
{
    $info = pdf_bin('pdfinfo');
    if ($info !== null) {
        $keluar = [];
        $kode = 0;
        @exec(escapeshellcmd($info) . ' ' . escapeshellarg($berkas) . ' 2>/dev/null', $keluar, $kode);
        foreach ($keluar as $baris) {
            if (preg_match('/^Pages:\s+(\d+)/i', trim($baris), $m)) {
                return (int)$m[1];
            }
        }
    }
    // Cadangan: hitung objek /Type /Page di dalam PDF (tanpa pustaka tambahan).
    $isi = (string)@file_get_contents($berkas);
    $jml = preg_match_all('#/Type\s*/Page[^s]#', $isi, $m);
    return (int)$jml;
}

/**
 * Konversi satu halaman PDF menjadi JPEG.
 *
 * @return array{path:string, lebar:int, tinggi:int, ukuran:int}
 */
function pdf_halaman_gambar(string $pdf, int $nomor, string $mutu = 'tinggi'): array
{
    $bin = pdf_bin('pdftoppm');
    if ($bin === null) {
        throw new RuntimeException('Server belum menyediakan pdftoppm (poppler-utils), konversi halaman tidak dapat dilakukan.');
    }
    $dpi = MUTU_DPI[$mutu] ?? MUTU_DPI['tinggi'];
    if (!is_dir(TMP_DIR)) {
        @mkdir(TMP_DIR, 0775, true);
    }
    $keluar = TMP_DIR . '/hal-' . getmypid() . '-' . bin2hex(random_bytes(4));

    $perintah = escapeshellcmd($bin)
        . ' -f ' . (int)$nomor . ' -l ' . (int)$nomor
        . ' -singlefile -jpeg -r ' . (int)$dpi
        . ' -jpegopt quality=' . (int)MUTU_KUALITAS_JPEG
        . ' ' . escapeshellarg($pdf)
        . ' ' . escapeshellarg($keluar)
        . ' 2>&1';

    $log = [];
    $kode = 0;
    @exec($perintah, $log, $kode);

    $jpg = $keluar . '.jpg';
    if (!is_file($jpg) || filesize($jpg) < 1000) {
        @unlink($jpg);
        throw new RuntimeException('Halaman ' . $nomor . ' gagal dikonversi' . ($log ? ': ' . implode(' ', array_slice($log, -3)) : '.'));
    }

    $ukuran = (int)filesize($jpg);
    $dimensi = @getimagesize($jpg) ?: [0, 0];
    return [
        'path'   => $jpg,
        'lebar'  => (int)($dimensi[0] ?? 0),
        'tinggi' => (int)($dimensi[1] ?? 0),
        'ukuran' => $ukuran,
    ];
}

/** Benar bila berkas benar-benar PDF (bukan hanya ekstensinya). */
function pdf_validasi(string $berkas): bool
{
    $fp = @fopen($berkas, 'rb');
    if (!$fp) {
        return false;
    }
    $kepala = (string)fread($fp, 5);
    fclose($fp);
    return $kepala === '%PDF-';
}

/** Benar bila berkas benar-benar gambar yang diizinkan. */
function gambar_validasi(string $berkas): ?string
{
    $info = @getimagesize($berkas);
    if (!$info) {
        return null;
    }
    $peta = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_GIF => 'gif'];
    return $peta[$info[2]] ?? null;
}

/** Hapus berkas sementara PDF/gambar milik satu bacaan. */
function pdf_bersihkan_sementara(int $bacaanId): void
{
    foreach (glob(PDF_DIR . '/bacaan-' . $bacaanId . '.*') ?: [] as $f) {
        @unlink($f);
    }
}
