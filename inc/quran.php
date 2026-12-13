<?php
/**
 * Modul AL-QUR'AN — 114 surah beserta artinya.
 *
 * Setiap surah berisi ayat dengan teks Arab berharakat, tulisan latin, dan terjemahan
 * (sumber: equran.id, terjemahan Kemenag). Data disemai dari `inc/data/quran.json`
 * oleh migrasi skema v8; penolong di berkas ini hanya MEMBACA.
 */

const QURAN_JUMLAH_SURAH = 114;
const QURAN_SLUG_KATEGORI = 'al-qur-an';

/** Pastikan 114 surah sudah tersemai (jaring pengaman bila penanda skema lebih baru dari isi). */
function quran_pastikan_terisi(): void
{
    static $sudah = false;
    if ($sudah) {
        return;
    }
    $jumlah = (int)db()->query('SELECT COUNT(*) FROM surah')->fetchColumn();
    if ($jumlah >= QURAN_JUMLAH_SURAH) {
        $sudah = true;
        return;
    }
    db()->exec('BEGIN IMMEDIATE');
    try {
        quran_semai(db());
        db()->exec('COMMIT');
    } catch (Throwable $ex) {
        db()->exec('ROLLBACK');
        throw $ex;
    }
    $sudah = true;
}

/** Semua surah (1..114) beserta nama, arti, tempat turun, dan jumlah ayat. */
function quran_semua_surah(): array
{
    quran_pastikan_terisi();
    return db()->query('SELECT nomor, nama, nama_latin, arti, tempat_turun, jumlah_ayat
                        FROM surah ORDER BY nomor')->fetchAll();
}

/** Satu surah berdasarkan nomor (1..114); null bila tidak ada. */
function quran_surah(int $nomor): ?array
{
    quran_pastikan_terisi();
    $st = db()->prepare('SELECT nomor, nama, nama_latin, arti, tempat_turun, jumlah_ayat FROM surah WHERE nomor = ?');
    $st->execute([$nomor]);
    return $st->fetch() ?: null;
}

/** Seluruh ayat satu surah (urut nomor). */
function quran_ayat(int $nomor): array
{
    $st = db()->prepare('SELECT nomor, arab, latin, arti FROM surah_ayat WHERE surah_nomor = ? ORDER BY nomor');
    $st->execute([$nomor]);
    return $st->fetchAll();
}

/** Total ayat seluruh Al-Qur'an (6236) — dipakai pada keterangan halaman daftar surah. */
function quran_jumlah_ayat(): int
{
    quran_pastikan_terisi();
    return (int)db()->query('SELECT COALESCE(SUM(jumlah_ayat), 0) FROM surah')->fetchColumn();
}

/** Jumlah surah & ayat untuk keterangan ringkas. */
function quran_ringkas_teks(): string
{
    return QURAN_JUMLAH_SURAH . ' surah · ' . number_format(quran_jumlah_ayat(), 0, ',', '.') . ' ayat';
}

/** Basmalah pembuka surah. */
function quran_basmalah(): string
{
    return 'بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ';
}

/** Surah 1 (Al-Fatihah) memuat basmalah sebagai ayat pertama; surah 9 (At-Taubah) tanpa basmalah. */
function quran_pakai_basmalah(int $nomor): bool
{
    return $nomor !== 1 && $nomor !== 9;
}

/**
 * Saring daftar surah dengan kata kunci (nomor, nama Arab, nama latin, arti, tempat turun).
 */
function quran_saring(array $semua, string $cari): array
{
    $cari = trim($cari);
    if ($cari === '') {
        return $semua;
    }
    $kata = preg_split('/\s+/', strtolower($cari)) ?: [];
    $hasil = [];
    foreach ($semua as $s) {
        $bahan = strtolower($s['nomor'] . ' ' . $s['nama'] . ' ' . $s['nama_latin'] . ' '
            . $s['arti'] . ' ' . $s['tempat_turun']);
        $cocok = true;
        foreach ($kata as $k) {
            if ($k !== '' && strpos($bahan, $k) === false) {
                $cocok = false;
                break;
            }
        }
        if ($cocok) {
            $hasil[] = $s;
        }
    }
    return $hasil;
}

/** Surah sebelum/berikutnya (null bila di ujung). */
function quran_sebelum(int $nomor): ?array
{
    return ($nomor > 1) ? quran_surah($nomor - 1) : null;
}

function quran_sesudah(int $nomor): ?array
{
    return ($nomor < QURAN_JUMLAH_SURAH) ? quran_surah($nomor + 1) : null;
}
