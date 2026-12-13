<?php
/**
 * Memproses halaman PDF menjadi gambar, sedikit demi sedikit.
 * Dipanggil berulang oleh panel admin (fetch JSON) atau lewat formulir biasa.
 */
require_once __DIR__ . '/inc/init.php';
require_login();

$mintaJson = ($_POST['format'] ?? 'json') === 'json';

function proses_jawab(array $data, bool $json): void
{
    if ($json) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
    if (!empty($data['ok_semua'])) {
        flash('Seluruh halaman selesai diproses.', 'ok');
    } elseif (!empty($data['ok'])) {
        flash('Halaman diproses: ' . (int)($data['siap'] ?? 0) . ' / ' . (int)($data['total'] ?? 0) . ' siap.', 'info');
    } else {
        flash((string)($data['pesan'] ?? 'Proses gagal.'), 'gagal');
    }
    redirect(!empty($data['kembali']) ? $data['kembali'] : 'admin.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php');
    exit;
}

csrf_cek();

$id = (int)($_POST['id'] ?? 0);
$nomor = max(1, (int)($_POST['nomor'] ?? 1));
$b = $id > 0 ? bacaan_by_id($id) : null;

if (!$b) {
    proses_jawab(['ok' => false, 'pesan' => 'Bacaan tidak ditemukan.'], $mintaJson);
}

$total = (int)$b['jumlah_halaman'];
if ($total <= 0) {
    proses_jawab(['ok' => false, 'pesan' => 'Jumlah halaman PDF belum diketahui. Unggah ulang berkas PDF.'], $mintaJson);
}

$pdf = PDF_DIR . '/bacaan-' . $id . '.pdf';
if (!is_file($pdf)) {
    proses_jawab([
        'ok'    => false,
        'pesan' => 'Berkas PDF sumber tidak ditemukan di server (mungkin proses sebelumnya tetap tersimpan). Unggah ulang PDF bila halaman belum lengkap.',
    ], $mintaJson);
}

@set_time_limit(0);
@ignore_user_abort(true);

$mutu = setting('mutu_halaman', 'tinggi');
$mutu = isset(MUTU_DPI[$mutu]) ? $mutu : 'tinggi';
$slugBerkas = preg_replace('/[^a-z0-9\-]/', '', (string)$b['slug']) ?: ('bacaan-' . $id);

$stAda = db()->prepare('SELECT COUNT(*) FROM halaman WHERE bacaan_id = ? AND nomor = ?');
$stSimpan = db()->prepare('INSERT INTO halaman (bacaan_id, nomor, url, lebar, tinggi, ukuran) VALUES (?,?,?,?,?,?)
                           ON CONFLICT(bacaan_id, nomor) DO UPDATE SET url = excluded.url, lebar = excluded.lebar,
                           tinggi = excluded.tinggi, ukuran = excluded.ukuran');

$selesaiProses = 0;
$catatan = '';
try {
    while ($nomor <= $total && $selesaiProses < PROSES_PER_MINTA) {
        $stAda->execute([$id, $nomor]);
        if ((int)$stAda->fetchColumn() > 0) {
            $nomor++;
            continue;
        }

        $gambar = pdf_halaman_gambar($pdf, $nomor, $mutu);
        $namaBerkas = $slugBerkas . '-hal-' . str_pad((string)$nomor, 3, '0', STR_PAD_LEFT) . '.jpg';
        $unggah = media_upload($gambar['path'], $namaBerkas, 'image/jpeg');
        @unlink($gambar['path']);

        $stSimpan->execute([$id, $nomor, $unggah['url'], $gambar['lebar'], $gambar['tinggi'], $gambar['ukuran']]);
        if (!empty($unggah['pesan'])) {
            $catatan = $unggah['pesan'];
        }
        $selesaiProses++;
        $nomor++;
    }
} catch (Throwable $ex) {
    $siapSekarang = (int)db()->query('SELECT COUNT(*) FROM halaman WHERE bacaan_id = ' . $id)->fetchColumn();
    proses_jawab([
        'ok'      => false,
        'pesan'   => $ex->getMessage(),
        'siap'    => $siapSekarang,
        'total'   => $total,
        'lanjut'  => $nomor,
        'selesai' => false,
    ], $mintaJson);
}

$siap = (int)db()->query('SELECT COUNT(*) FROM halaman WHERE bacaan_id = ' . $id)->fetchColumn();
$semua = $siap >= $total;

db()->prepare('UPDATE bacaan SET halaman_siap = ?, selesai = ?, diubah = ? WHERE id = ?')
    ->execute([$siap, $semua ? 1 : 0, date('Y-m-d H:i:s'), $id]);

if ($semua) {
    // Sumber PDF sementara tidak diperlukan lagi (salinan asli tetap tersimpan di pdf_url).
    pdf_bersihkan_sementara($id);
    catat_admin('selesai-proses', $b['judul'] . ' — ' . $total . ' halaman');
}

$data = [
    'ok'       => true,
    'siap'     => $siap,
    'total'    => $total,
    'lanjut'   => min($nomor, $total),
    'selesai'  => $semua,
    'ok_semua' => $semua,
    'pesan'    => $catatan !== '' ? $catatan : '',
    'kembali'  => 'admin.php',
];

if ($mintaJson) {
    proses_jawab($data, true);
}
proses_jawab(['ok' => !$semua, 'siap' => $siap, 'total' => $total, 'kembali' => 'admin_bacaan.php?id=' . $id . '&proses=1'] + ($semua ? ['ok_semua' => true] : []), false);
