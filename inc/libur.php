<?php
/**
 * Modul HARI LIBUR NASIONAL Indonesia.
 *
 * Acuan: Keputusan Presiden Nomor 8 Tahun 2024 (17 hari libur nasional) beserta
 * Keputusan Bersama Menteri Agama, Menteri Ketenagakerjaan, dan Menteri PANRB
 * ("SKB 3 Menteri") yang menetapkan tanggalnya setiap tahun.
 *
 * Tiga kelompok perhitungan:
 *  1. TANGGAL TETAP (Masehi)          → libur_tetap()
 *  2. DAPAT DIHITUNG
 *     - Kristen  : Paskah (computus) → Jumat Agung, Paskah, Kenaikan Yesus Kristus
 *     - Hijriah  : dari tabel Kemenag (`inc/data/hijriyah.json`) — tanggalnya SAMA dengan
 *                  ketetapan SKB, jadi tidak disalin ulang ke berkas data.
 *  3. DITETAPKAN SETIAP TAHUN         → `inc/data/libur_nasional.json`
 *     (Tahun Baru Imlek, Hari Suci Nyepi, Hari Raya Waisak). Tahun yang belum terbit
 *     SKB-nya tidak diisi — jangan pernah menebak tanggalnya.
 *
 * Jangan menulis daftar libur/tanggalnya langsung di halaman: pakai penolong di sini.
 */

require_once __DIR__ . '/hijriyah.php';

/** Kelompok hari libur (dipakai sebagai keterangan kecil pada daftar). */
const LIBUR_JENIS = [
    'nasional' => 'Nasional',
    'kristen'  => 'Kristen',
    'islam'    => 'Islam',
    'tionghoa' => 'Tionghoa',
    'hindu'    => 'Hindu',
    'buddha'   => 'Buddha',
];

/**
 * Hari libur nasional yang tanggalnya TETAP setiap tahun (format bulan-tanggal).
 * @return array<int,array{tanggal:string,judul:string,jenis:string}>
 */
function libur_tetap(): array
{
    return [
        ['tanggal' => '01-01', 'judul' => 'Tahun Baru Masehi', 'jenis' => 'nasional'],
        ['tanggal' => '05-01', 'judul' => 'Hari Buruh Internasional', 'jenis' => 'nasional'],
        ['tanggal' => '06-01', 'judul' => 'Hari Lahir Pancasila', 'jenis' => 'nasional'],
        ['tanggal' => '08-17', 'judul' => 'Hari Kemerdekaan Republik Indonesia', 'jenis' => 'nasional'],
        ['tanggal' => '12-25', 'judul' => 'Hari Raya Natal', 'jenis' => 'nasional'],
    ];
}

/**
 * Hari libur nasional yang tanggal Hijriahnya tetap (dari tabel Kemenag).
 * @return array<int,array{bulan:int,tanggal:int,judul:string}>
 */
function libur_islam_peta(): array
{
    return [
        ['bulan' => 1,  'tanggal' => 1,  'judul' => 'Tahun Baru Islam Hijriah'],
        ['bulan' => 3,  'tanggal' => 12, 'judul' => 'Maulid Nabi Muhammad SAW'],
        ['bulan' => 7,  'tanggal' => 27, 'judul' => 'Isra Mikraj Nabi Muhammad SAW'],
        ['bulan' => 10, 'tanggal' => 1,  'judul' => 'Idulfitri (hari pertama)'],
        ['bulan' => 10, 'tanggal' => 2,  'judul' => 'Idulfitri (hari kedua)'],
        ['bulan' => 12, 'tanggal' => 10, 'judul' => 'Iduladha'],
    ];
}

/** Tanggal Paskah (Masehi) satu tahun — algoritma computus Gregorius. */
function libur_paskah(int $tahun): string
{
    $a = $tahun % 19;
    $b = intdiv($tahun, 100);
    $c = $tahun % 100;
    $d = intdiv($b, 4);
    $e = $b % 4;
    $f = intdiv($b + 8, 25);
    $g = intdiv($b - $f + 1, 3);
    $h = (19 * $a + $b - $d - $g + 15) % 30;
    $i = intdiv($c, 4);
    $k = $c % 4;
    $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
    $m = intdiv($a + 11 * $h + 22 * $l, 451);
    $bulan = intdiv($h + $l - 7 * $m + 114, 31);
    $hari = (($h + $l - 7 * $m + 114) % 31) + 1;
    return sprintf('%04d-%02d-%02d', $tahun, $bulan, $hari);
}

/** Isi inc/data/libur_nasional.json (dibaca sekali per permintaan). */
function libur_data(): array
{
    static $cache = null;
    if (is_array($cache)) {
        return $cache;
    }
    $cache = ['tahunan' => [], 'sumber' => '', 'catatan' => ''];
    $berkas = __DIR__ . '/data/libur_nasional.json';
    if (!is_file($berkas)) {
        return $cache;
    }
    $isi = json_decode((string)@file_get_contents($berkas), true);
    if (!is_array($isi)) {
        return $cache;
    }
    $tahunan = is_array($isi['tahunan'] ?? null) ? $isi['tahunan'] : [];
    foreach ($tahunan as $tahun => $daftar) {
        if (!is_array($daftar)) {
            continue;
        }
        foreach ($daftar as $l) {
            $tanggal = (string)($l['tanggal'] ?? '');
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) || (int)substr($tanggal, 0, 4) !== (int)$tahun) {
                continue;
            }
            $cache['tahunan'][(int)$tahun][] = [
                'tanggal' => $tanggal,
                'judul'   => (string)($l['judul'] ?? 'Hari Libur Nasional'),
                'jenis'   => (string)($l['jenis'] ?? 'nasional'),
            ];
        }
    }
    $cache['sumber'] = (string)($isi['sumber'] ?? '');
    $cache['catatan'] = (string)($isi['catatan'] ?? '');
    return $cache;
}

/** Keterangan sumber (untuk catatan di halaman). */
function libur_sumber(): string
{
    $sumber = libur_data()['sumber'];
    return $sumber !== ''
        ? $sumber
        : 'Keputusan Presiden Nomor 8 Tahun 2024 dan SKB 3 Menteri';
}

/** Benar bila tanggal libur tahun itu sudah ditetapkan SKB 3 Menteri (ada di berkas data). */
function libur_tahunan_ada(int $tahun): bool
{
    return !empty(libur_data()['tahunan'][$tahun]);
}

/** Tahun terakhir yang tanggal tahunannya sudah tersedia (0 = belum ada sama sekali). */
function libur_tahunan_terakhir(): int
{
    $tahun = array_keys(libur_data()['tahunan']);
    return $tahun ? (int)max($tahun) : 0;
}

/**
 * Seluruh hari libur nasional satu tahun Masehi, urut tanggal.
 *
 * @return array<int,array{tanggal:string,judul:string,jenis:string,tahun:int}>
 */
function libur_nasional(int $tahun): array
{
    $hasil = [];

    // 1. Tanggal tetap.
    foreach (libur_tetap() as $l) {
        $hasil[] = [
            'tanggal' => $tahun . '-' . $l['tanggal'],
            'judul'   => $l['judul'],
            'jenis'   => $l['jenis'],
            'perkiraan' => false,
        ];
    }

    // 2. Kristen: Paskah & dua hari raya yang mengikutinya.
    if ($tahun >= 1900 && $tahun <= 2200) {
        $paskah = libur_paskah($tahun);
        $ts = strtotime($paskah);
        if ($ts !== false) {
            $hasil[] = ['tanggal' => date('Y-m-d', strtotime('-2 day', $ts)),
                        'judul' => 'Wafat Yesus Kristus (Jumat Agung)', 'jenis' => 'kristen', 'perkiraan' => false];
            $hasil[] = ['tanggal' => $paskah,
                        'judul' => 'Kebangkitan Yesus Kristus (Paskah)', 'jenis' => 'kristen', 'perkiraan' => false];
            $hasil[] = ['tanggal' => date('Y-m-d', strtotime('+39 day', $ts)),
                        'judul' => 'Kenaikan Yesus Kristus', 'jenis' => 'kristen', 'perkiraan' => false];
        }
    }

    // 3. Hijriah: dari tabel Kemenag (tanggalnya sama dengan ketetapan SKB).
    $awal = masehi_ke_hijri($tahun, 1, 1);
    $akhir = masehi_ke_hijri($tahun, 12, 31);
    $h = (int)$awal['h'];
    $m = (int)$awal['m'];
    $peta = libur_islam_peta();
    for ($i = 0; $i <= 14; $i++) {   // satu tahun Masehi memuat 12–13 bulan Hijriah
        $info = hijriyah_bulan_info($h, $m);
        foreach ($peta as $l) {
            if ($l['bulan'] !== $m) {
                continue;
            }
            $tanggal = hijriyah_ke_masehi($h, $m, (int)$l['tanggal']);
            if ($tanggal !== null && (int)substr($tanggal, 0, 4) === $tahun) {
                $hasil[] = [
                    'tanggal'   => $tanggal,
                    'judul'     => $l['judul'],
                    'jenis'     => 'islam',
                    'perkiraan' => (bool)$info['perkiraan'],
                ];
            }
        }
        if ($h === (int)$akhir['h'] && $m === (int)$akhir['m']) {
            break;
        }
        $lanjut = hijriyah_bulan_geser($h, $m, 1);
        $h = (int)$lanjut['h'];
        $m = (int)$lanjut['m'];
    }

    // 4. Tanggal yang ditetapkan setiap tahun (Imlek, Nyepi, Waisak).
    foreach (libur_data()['tahunan'][$tahun] ?? [] as $l) {
        $hasil[] = [
            'tanggal'   => $l['tanggal'],
            'judul'     => $l['judul'],
            'jenis'     => $l['jenis'],
            'perkiraan' => false,
        ];
    }

    usort($hasil, static fn(array $x, array $y): int => strcmp((string)$x['tanggal'], (string)$y['tanggal']));
    return $hasil;
}

/**
 * Peta hari libur nasional satu tahun: 'Y-m-d' => daftar entri.
 *
 * @return array<string,array<int,array>>
 */
function libur_nasional_peta(int $tahun): array
{
    static $cache = [];
    if (isset($cache[$tahun])) {
        return $cache[$tahun];
    }
    $peta = [];
    foreach (libur_nasional($tahun) as $l) {
        $peta[$l['tanggal']][] = $l;
    }
    $cache[$tahun] = $peta;
    return $peta;
}

/** Hari libur nasional pada satu tanggal ('Y-m-d'); daftar kosong bila bukan libur. */
function libur_pada(string $tanggal): array
{
    $tanggal = substr($tanggal, 0, 10);
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
        return [];
    }
    return libur_nasional_peta((int)substr($tanggal, 0, 4))[$tanggal] ?? [];
}

/** Benar bila tanggal itu hari libur nasional. */
function libur_nasional_tanggal(string $tanggal): bool
{
    return libur_pada($tanggal) !== [];
}

/**
 * Hari libur nasional pada satu bulan Masehi, urut tanggal.
 *
 * @return array<int,array{tanggal:string,judul:string,jenis:string,perkiraan:bool}>
 */
function libur_bulan(int $t, int $b): array
{
    $awalan = sprintf('%04d-%02d-', $t, $b);
    $hasil = [];
    foreach (libur_nasional($t) as $l) {
        if (str_starts_with((string)$l['tanggal'], $awalan)) {
            $hasil[] = $l;
        }
    }
    return $hasil;
}

/** Keterangan jenis libur ("Nasional", "Islam", …). */
function libur_jenis_teks(string $jenis): string
{
    return LIBUR_JENIS[$jenis] ?? 'Nasional';
}

/**
 * Teks ringkas untuk satu tanggal libur: "17 Agustus 2026 — Hari Kemerdekaan …".
 * @param array $libur satu entri dari libur_nasional()
 */
function libur_teks(array $libur): string
{
    return hijriyah_masehi_teks((string)$libur['tanggal']) . ' — ' . $libur['judul'];
}
