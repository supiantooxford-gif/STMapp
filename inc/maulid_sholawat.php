<?php
/**
 * DAFTAR JUDUL MAULID & SHOLAWAT (permintaan pemilik v1.11.3 / skema v15).
 *
 * Pemilik meminta kategori **Maulid** dan **Sholawat** diisi daftar judulnya lebih dulu:
 *     "Setiap bagian kosongkan dulu sampai ada pengembangan isi selanjutnya."
 * Karena itu setiap judul dibuat sebagai satu baris `bacaan` dengan penanda
 * **`tahap = 1`** (sudah terdaftar & tampil di daftar, tetapi ISI-nya sengaja kosong).
 * Halaman bacaan yang masih `tahap` menampilkan kartu "Masih dalam tahap pengembangan".
 *
 * 🚨 JANGAN mengisi `halaman`/`ayat` dari modul ini — isinya akan dikerjakan pada
 *    pengembangan berikutnya. Menghapus penanda tahap = bacaan itu tidak lagi dianggap
 *    "rencana" (halaman publik akan 404 lagi bila belum punya isi).
 *
 * Satu sumber kebenaran daftar judul: fungsi `maulid_sholawat_judul()` di bawah.
 */

const MAULID_KATEGORI = 'maulid';
const SHOLAWAT_KATEGORI = 'sholawat';
/** Penanda supaya penyemaian HANYA berjalan SEKALI (judul yang dihapus pemilik tidak muncul lagi). */
const MAULID_SHOLAWAT_PENANDA = 'maulid_sholawat_daftar_disemai';

/**
 * Daftar judul per kategori: [slug kategori => [nama kategori, ikon, keterangan, urutan,
 * [['judul', 'slug'], …]]].
 */
function maulid_sholawat_judul(): array
{
    $maulid = [
        ['Maulid Diba’i', 'maulid-dibai'],
        ['Maulid Barzanji', 'maulid-barzanji'],
        ['Maulid Syarafil Anam', 'maulid-syarafil-anam'],
        ['Simthud Durar', 'simthud-durar'],
        ['Qasidah Burdah', 'qasidah-burdah'],
        ['Adl-Dliyatul Lami’', 'adl-dliyatul-lami'],
        ['Maulid ‘Azab', 'maulid-azab'],
    ];

    $sholawat = [
        ['Sholawat Nariyah', 'sholawat-nariyah'],
        ['Sholawat Thibbil Qulub', 'sholawat-thibbil-qulub'],
        ['Sholawat Munjiyat', 'sholawat-munjiyat'],
        ['Sholawat Uhudiyah', 'sholawat-uhudiyah'],
        ['Sholawat Adhimiyah', 'sholawat-adhimiyah'],
        ['Sholawat Asnawiyah', 'sholawat-asnawiyah'],
        ['Sholawat Asyghil', 'sholawat-asyghil'],
        ['Sholawat Badar', 'sholawat-badar'],
        ['Sholawat Bariyyah', 'sholawat-bariyyah'],
        ['Sholawat Basyairul Khairat', 'sholawat-basyairul-khairat'],
        ['Sholawat Busro', 'sholawat-busro'],
        ['Sholawat Farah', 'sholawat-farah'],
        ['Sholawat Fatih', 'sholawat-fatih'],
        ['Sholawat Fi Hubbi Sayyidina Muhammad', 'sholawat-fi-hubbi-sayyidina-muhammad'],
        ['Sholawat Haji', 'sholawat-haji'],
        ['Sholawat Ibrahimiyah', 'sholawat-ibrahimiyah'],
        ['Sholawat Jalbir Rizqi', 'sholawat-jalbir-rizqi'],
        ['Sholawat Kamaliyah', 'sholawat-kamaliyah'],
        ['Sholawat Li Khomsatun', 'sholawat-li-khomsatun'],
        ['Sholawat Masyisyiyah', 'sholawat-masyisyiyah'],
        ['Sholawat Nahdliyah', 'sholawat-nahdliyah'],
        ['Sholawat Nur Dzati', 'sholawat-nur-dzati'],
        ['Sholawat Nuril Anwar', 'sholawat-nuril-anwar'],
        ['Sholawat Rifai’yah', 'sholawat-rifaiyah'],
        ['Sholawat Sa’adah', 'sholawat-saadah'],
        ['Sholawat Surur', 'sholawat-surur'],
        ['Sholawat Syaihona Kholil', 'sholawat-syaihona-kholil'],
        ['Sholawat Syifa’', 'sholawat-syifa'],
        ['Sholawat Tarhim', 'sholawat-tarhim'],
        ['Sholawat Thariqiyah', 'sholawat-thariqiyah'],
    ];

    return [
        MAULID_KATEGORI   => ['Maulid', 'bintang', 'Maulid Diba’i, Barzanji, Simthud Durar, dan lainnya.', 8, $maulid],
        SHOLAWAT_KATEGORI => ['Sholawat', 'bintang', 'Kumpulan sholawat yang biasa dibaca di majelis.', 9, $sholawat],
    ];
}

/** Pastikan satu kategori ada; kembalikan id-nya. Kategori yang sudah ada TIDAK diubah. */
function maulid_sholawat_kategori(PDO $pdo, string $slug, string $nama, string $ikon, string $keterangan, int $urutan): int
{
    $st = $pdo->prepare('SELECT id FROM kategori WHERE slug = ?');
    $st->execute([$slug]);
    $id = (int)($st->fetchColumn() ?: 0);
    $st->closeCursor();
    if ($id > 0) {
        return $id;
    }
    $pdo->prepare('INSERT INTO kategori (nama, slug, ikon, keterangan, urutan, aktif) VALUES (?,?,?,?,?,1)')
        ->execute([$nama, $slug, $ikon, $keterangan, $urutan]);
    return (int)$pdo->lastInsertId();
}

/**
 * Semai daftar judul Maulid & Sholawat sebagai bacaan TANPA ISI (`tahap = 1`).
 *
 * Idempoten: dijaga penanda `maulid_sholawat_daftar_disemai` supaya migrasi yang terulang
 * (mis. penanda `.schema_ok` hilang) tidak menghidupkan lagi judul yang sudah dihapus pemilik.
 */
function maulid_sholawat_semai(PDO $pdo): void
{
    $st = $pdo->prepare('SELECT nilai FROM app_pengaturan WHERE kunci = ?');
    $st->execute([MAULID_SHOLAWAT_PENANDA]);
    $sudah = trim((string)$st->fetchColumn()) === '1';
    $st->closeCursor();

    if ($sudah) {
        return;
    }

    $sekarang = date('Y-m-d H:i:s');
    $stBacaan = $pdo->prepare('INSERT OR IGNORE INTO bacaan
        (kategori_id, judul, slug, keterangan, jumlah_halaman, halaman_siap, selesai, urutan, tampil, tahap, dibuat, diubah)
        VALUES (?,?,?,\'\',0,0,1,?,1,1,?,?)');

    foreach (maulid_sholawat_judul() as $slugKategori => [$nama, $ikon, $keterangan, $urutan, $daftar]) {
        $kategoriId = maulid_sholawat_kategori($pdo, $slugKategori, $nama, $ikon, $keterangan, $urutan);
        foreach ($daftar as $i => [$judul, $slug]) {
            $stBacaan->execute([$kategoriId, $judul, $slug, $i + 1, $sekarang, $sekarang]);
        }
    }

    // Penanda ditulis PALING AKHIR: bila proses terputus di tengah, migrasi akan mengulanginya
    // (INSERT OR IGNORE membuat pengulangan itu tidak menggandakan baris).
    $pdo->prepare('INSERT OR REPLACE INTO app_pengaturan (kunci, nilai) VALUES (?, ?)')
        ->execute([MAULID_SHOLAWAT_PENANDA, '1']);
}

/** Jumlah judul pada daftar (dipakai uji & keterangan halaman). */
function maulid_sholawat_jumlah(): array
{
    $hasil = [];
    foreach (maulid_sholawat_judul() as $slug => $data) {
        $hasil[$slug] = count($data[4]);
    }
    return $hasil;
}
