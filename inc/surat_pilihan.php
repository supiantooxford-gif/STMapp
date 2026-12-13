<?php
/**
 * Modul SURAT PILIHAN — tujuh surah pilihan pada kategori `surat-pilihan`.
 *
 * Permintaan pemilik (v1.9.0): kategori **Surat Pilihan** diisi tujuh surah:
 * Al-Mulk, Al-Waqi'ah, Al-Kahfi, As-Sajdah, Al-Insan, Ar-Rahman, Luqman.
 *
 * 🚨 Teks ayat diambil APA ADANYA dari `inc/data/quran.json` (sumber yang sama dengan
 *    kategori Al-Qur'an, 6236 ayat) — JANGAN mengetik ulang teks Al-Qur'an dengan tangan
 *    dan jangan menyimpan salinan kedua di berkas data tersendiri.
 *
 * Tiap surah menjadi SATU bacaan (satu kartu) di kategori Surat Pilihan, dan dibaca
 * dengan pembaca teks per ayat yang sama dengan Surat Yaasin (`inc/bacaan_teks.php`).
 */

const SURAT_PILIHAN_KATEGORI = 'surat-pilihan';

/**
 * Daftar tujuh surah pilihan — urutannya sesuai permintaan pemilik.
 * `slug` dipakai sebagai alamat bacaan (`bacaan.php?b=<slug>`).
 */
function surat_pilihan_daftar(): array
{
    return [
        ['nomor' => 67, 'slug' => 'al-mulk',    'judul' => 'Al-Mulk'],
        ['nomor' => 56, 'slug' => 'al-waqiah',  'judul' => "Al-Waqi'ah"],
        ['nomor' => 18, 'slug' => 'al-kahfi',   'judul' => 'Al-Kahfi'],
        ['nomor' => 32, 'slug' => 'as-sajdah',  'judul' => 'As-Sajdah'],
        ['nomor' => 76, 'slug' => 'al-insan',   'judul' => 'Al-Insan'],
        ['nomor' => 55, 'slug' => 'ar-rahman',  'judul' => 'Ar-Rahman'],
        ['nomor' => 31, 'slug' => 'luqman',     'judul' => 'Luqman'],
    ];
}

/** Nomor surah dari slug bacaan Surat Pilihan; 0 bila bukan bagian dari daftar itu. */
function surat_pilihan_nomor(string $slug): int
{
    foreach (surat_pilihan_daftar() as $s) {
        if ($s['slug'] === $slug) {
            return (int)$s['nomor'];
        }
    }
    return 0;
}

/**
 * Keterangan (ringkas) satu surah pilihan. Hanya MEMBACA tabel `surah`.
 * Dipakai pembaca teks (`inc/bacaan_teks.php`) untuk mencetak nomor surah, nama Arab,
 * dan tempat turun — tanpa menulis daftar itu di halaman.
 */
function surat_pilihan_info(string $slug): ?array
{
    $nomor = surat_pilihan_nomor($slug);
    if ($nomor === 0) {
        return null;
    }
    return quran_surah($nomor);
}

/**
 * Semai bacaan + ayat tujuh surah pilihan secara idempoten (INSERT OR IGNORE), sehingga
 * suntingan pemilik tidak tertimpa bila migrasi terulang. TIDAK membuka transaksi sendiri:
 * pemanggil yang mengelola (`ensure_schema()` memakai satu BEGIN IMMEDIATE).
 */
function surat_pilihan_semai(PDO $pdo): int
{
    $data = quran_data();
    if ($data === null) {
        return 0;
    }

    $surahPeta = [];
    foreach ($data['surah'] as $s) {
        $surahPeta[(int)$s['nomor']] = $s;
    }

    $stKategori = $pdo->prepare('SELECT id FROM kategori WHERE slug = ?');
    $stKategori->execute([SURAT_PILIHAN_KATEGORI]);
    $kategori = (int)($stKategori->fetchColumn() ?: 0);
    if ($kategori === 0) {
        $pdo->exec("INSERT OR IGNORE INTO kategori (nama, slug, ikon, keterangan, urutan, aktif)
                    VALUES ('Surat Pilihan', 'surat-pilihan', 'surat',
                            'Al-Mulk, Al-Waqi''ah, Al-Kahfi, As-Sajdah, Al-Insan, Ar-Rahman, dan Luqman.', 7, 1)");
        $stKategori->execute([SURAT_PILIHAN_KATEGORI]);
        $kategori = (int)($stKategori->fetchColumn() ?: 0);
    }

    $stCari = $pdo->prepare('SELECT id FROM bacaan WHERE slug = ?');
    $stBaru = $pdo->prepare('INSERT INTO bacaan (kategori_id, judul, slug, keterangan, jumlah_halaman,
                             halaman_siap, selesai, urutan, tampil, dibuat, diubah)
                             VALUES (?,?,?,?,0,0,1,?,1,?,?)');
    $stAyat = $pdo->prepare('INSERT OR IGNORE INTO ayat (bacaan_id, nomor, arab, latin, arti)
                             VALUES (?,?,?,?,?)');

    $jumlah = 0;
    foreach (surat_pilihan_daftar() as $urut => $s) {
        $nomor = (int)$s['nomor'];
        $daftar = $data['ayat'][$nomor] ?? [];
        if (!$daftar) {
            continue;
        }

        $stCari->execute([$s['slug']]);
        $bacaan = (int)($stCari->fetchColumn() ?: 0);
        if ($bacaan === 0) {
            $info = $surahPeta[$nomor] ?? null;
            $ket = 'Surah ke-' . $nomor . ' · ' . count($daftar) . ' ayat'
                 . ($info ? ' · ' . $info['tempat_turun'] : '')
                 . ': teks Arab berharakat, tulisan latin, dan terjemahan.';
            $sekarang = date('Y-m-d H:i:s');
            $stBaru->execute([$kategori, (string)$s['judul'], (string)$s['slug'], $ket,
                              (int)$urut + 1, $sekarang, $sekarang]);
            $bacaan = (int)$pdo->lastInsertId();
        }

        foreach ($daftar as $a) {
            $stAyat->execute([$bacaan, (int)$a[0], (string)$a[1], (string)$a[2], (string)$a[3]]);
            $jumlah++;
        }
    }
    return $jumlah;
}

/**
 * Jaring pengaman: semai ulang isi Surat Pilihan bila basis data belum memuatnya
 * (mis. penanda `.schema_ok` lebih baru daripada isi basis data karena migrasi terputus).
 * Pemeriksaan memakai SELECT sehingga permintaan biasa tidak menulis apa pun.
 */
function surat_pilihan_pastikan_terisi(): void
{
    static $sudah = false;
    if ($sudah) {
        return;
    }
    $sudah = true;

    $daftar = surat_pilihan_daftar();
    $tanda = implode(',', array_fill(0, count($daftar), '?'));
    $st = db()->prepare('SELECT COUNT(DISTINCT b.slug) FROM bacaan b
                         JOIN ayat a ON a.bacaan_id = b.id
                         WHERE b.slug IN (' . $tanda . ')');
    $st->execute(array_column($daftar, 'slug'));
    if ((int)$st->fetchColumn() >= count($daftar)) {
        return;
    }

    db()->exec('BEGIN IMMEDIATE');
    try {
        surat_pilihan_semai(db());
        db()->exec('COMMIT');
    } catch (Throwable $ex) {
        db()->exec('ROLLBACK');
        throw $ex;
    }
}
