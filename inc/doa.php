<?php
/**
 * Modul DOA — 12 kelompok doa pada kategori `doa`.
 *
 * Permintaan pemilik (v1.10.0): "Pada Bagian Do'a isi dengan: Doa Harian, Doa Rezeki,
 * Doa Tolak Bala, Doa Kesehatan, Doa Perjalanan, Doa Ilmu, Doa Waktu Tertentu,
 * Doa Kualitas Diri, Doa Pernikahan & Rumah Tangga, Doa Hamil & Persalinan,
 * Doa Para Nabi di Al-Qur'an, Doa Kematian."
 *
 * Keputusan pemilik (pertanyaan pilihan dijawab):
 *  - 12 KARTU KELOMPOK di dalam kategori "Doa"; tiap kelompok satu halaman berisi doa-doanya.
 *  - Tiap doa ditampilkan Arab + tulisan latin + terjemahan (seperti Surat Yaasin).
 *  - Sumber tiap doa DICETAK KECIL di bawah doanya.
 *
 * 🚨 Isi doa ada di `inc/data_doa.php` yang DIHASILKAN `stm_buat_data_doa.php` (root
 *    workspace) — jangan menyunting berkas data dengan tangan. Teks ayat Al-Qur'an diambil
 *    apa adanya dari `inc/data/quran.json` (terjemahan Kemenag), bukan diketik ulang.
 *
 * Tiap kelompok = satu baris `bacaan` di kategori Doa; tiap doa = satu baris `ayat`
 * (kolom `judul` = nama doa, `sumber` + `catatan` diisi sejak skema v11).
 */

require_once __DIR__ . '/data_doa.php';

/** Slug kategori tempat seluruh kelompok doa diletakkan. */
const DOA_KATEGORI = 'doa';

/** Slug cadangan: kategori bawaan instalasi baru bernama "Doa & Dzikir". */
const DOA_KATEGORI_CADANGAN = 'doa-dzikir';

/** Seluruh kelompok doa (judul, ikon, keterangan, urutan, doa[]) — urut sesuai permintaan. */
function doa_kelompok(): array
{
    return DOA_KELOMPOK;
}

/** Jumlah seluruh doa pada semua kelompok. */
function doa_jumlah(): int
{
    $n = 0;
    foreach (DOA_KELOMPOK as $g) {
        $n += count($g['doa']);
    }
    return $n;
}

/** Keterangan ringkas satu kelompok (dipakai panel admin & halaman kategori). */
function doa_kelompok_ringkas(string $slug): string
{
    $g = DOA_KELOMPOK[$slug] ?? null;
    if ($g === null) {
        return '';
    }
    return count($g['doa']) . ' doa: ' . $g['keterangan'];
}

/** Keterangan bawaan skema v11 (sebelum diperbaiki migrasi v12). */
function doa_keterangan_lama(int $jumlahDoa): string
{
    return $jumlahDoa . ' doa · Arab, latin, dan terjemahan.';
}

/**
 * Migrasi v12: ganti keterangan kelompok doa yang MASIH memakai teks bawaan v11 menjadi
 * kalimat pengantar kelompoknya. Tanpa ini kata "19 doa" tercetak dua kali pada satu kartu
 * (keterangan + meta jumlah). Hanya mengubah baris yang isinya masih identik dengan teks
 * bawaan itu — keterangan yang sudah disunting pemilik tidak disentuh.
 */
function doa_perbaiki_keterangan(PDO $pdo): void
{
    $st = $pdo->prepare('UPDATE bacaan SET keterangan = ? WHERE slug = ? AND keterangan = ?');
    foreach (DOA_KELOMPOK as $slug => $g) {
        $st->execute([
            (string)$g['keterangan'],
            (string)$slug,
            doa_keterangan_lama(count($g['doa'])),
        ]);
    }
}

/**
 * Kategori tempat kelompok doa diletakkan: `doa` bila ada, selain itu `doa-dzikir`
 * (bawaan instalasi baru), dan bila keduanya tidak ada, kategori `doa` dibuat.
 * Hanya MEMBACA bila kategorinya sudah ada.
 */
function doa_kategori_id(PDO $pdo): int
{
    $st = $pdo->prepare('SELECT id FROM kategori WHERE slug = ?');
    foreach ([DOA_KATEGORI, DOA_KATEGORI_CADANGAN] as $slug) {
        $st->execute([$slug]);
        $id = (int)($st->fetchColumn() ?: 0);
        $st->closeCursor();
        if ($id > 0) {
            return $id;
        }
    }
    return 0;
}

/**
 * Semai 12 kelompok doa secara IDEMPOTEN (INSERT OR IGNORE): menjalankan ulang migrasi tidak
 * menimpa suntingan pemilik maupun menghidupkan lagi doa yang sudah ia hapus dari kelompoknya.
 * TIDAK membuka transaksi sendiri — pemanggil yang mengelola (`ensure_schema()` memakai satu
 * BEGIN IMMEDIATE).
 */
function doa_semai(PDO $pdo): int
{
    $kategori = doa_kategori_id($pdo);
    if ($kategori === 0) {
        $pdo->exec("INSERT OR IGNORE INTO kategori (nama, slug, ikon, keterangan, urutan, aktif)
                    VALUES ('Doa', 'doa', 'tangan', 'Kumpulan doa harian, rezeki, tolak bala, kesehatan, dan lainnya.', 3, 1)");
        $kategori = doa_kategori_id($pdo);
        if ($kategori === 0) {
            return 0;
        }
    }

    $stCari = $pdo->prepare('SELECT id FROM bacaan WHERE slug = ?');
    $stBaru = $pdo->prepare('INSERT INTO bacaan (kategori_id, judul, slug, keterangan, jumlah_halaman,
                             halaman_siap, selesai, urutan, tampil, dibuat, diubah)
                             VALUES (?,?,?,?,0,0,1,?,1,?,?)');
    $stAyat = $pdo->prepare('INSERT OR IGNORE INTO ayat (bacaan_id, nomor, judul, arab, latin, arti, sumber, catatan)
                             VALUES (?,?,?,?,?,?,?,?)');

    $sekarang = date('Y-m-d H:i:s');
    $jumlah = 0;
    foreach (DOA_KELOMPOK as $slug => $g) {
        $stCari->execute([$slug]);
        $bacaan = (int)($stCari->fetchColumn() ?: 0);
        $stCari->closeCursor();
        if ($bacaan === 0) {
            $stBaru->execute([
                $kategori,
                (string)$g['judul'],
                (string)$slug,
                (string)$g['keterangan'],
                (int)$g['urutan'],
                $sekarang,
                $sekarang,
            ]);
            $bacaan = (int)$pdo->lastInsertId();
        }

        $nomor = 0;
        foreach ($g['doa'] as $d) {
            $nomor++;
            $stAyat->execute([
                $bacaan,
                $nomor,
                (string)$d['judul'],
                (string)$d['arab'],
                (string)$d['latin'],
                (string)$d['arti'],
                (string)($d['sumber'] ?? ''),
                (string)($d['catatan'] ?? ''),
            ]);
            $jumlah++;
        }
    }
    return $jumlah;
}
