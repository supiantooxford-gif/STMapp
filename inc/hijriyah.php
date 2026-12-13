<?php
/**
 * Modul KALENDER HIJRIYAH INDONESIA.
 *
 * Awal setiap bulan Hijriah diambil dari **Kalender Hijriah Indonesia** yang ditetapkan
 * Kementerian Agama RI (kriteria MABIMS / imkanur rukyat) dan disimpan di
 * `inc/data/hijriyah.json`. Kemenag menetapkan awal bulan lewat sidang isbat, jadi
 * tanggalnya TIDAK selalu sama dengan rumus hisab maupun Umm al-Qura — karena itu
 * aplikasi ini MEMBACA tabel, bukan menghitung sendiri.
 *
 * Di luar jangkauan tabel (sebelum 1445 H / sesudah 1455 H) dipakai hisab aritmetika
 * tabular (Kuwaiti) dan hasilnya DIBERI TANDA "perkiraan" — jangan pernah menampilkan
 * angka perkiraan sebagai ketetapan Kemenag.
 *
 * Jangan menulis ulang nama bulan/hari besar di halaman: pakai penolong di berkas ini.
 */

const HIJRIYAH_SLUG_KATEGORI = 'kalender-hijriyah';
const HIJRIYAH_JUMLAH_BULAN = 12;

/** Nama bulan Hijriah (Indonesia). */
const HIJRIYAH_BULAN = [
    1 => 'Muharram', 2 => 'Safar', 3 => 'Rabiul Awal', 4 => 'Rabiul Akhir',
    5 => 'Jumadil Awal', 6 => 'Jumadil Akhir', 7 => 'Rajab', 8 => 'Syaban',
    9 => 'Ramadan', 10 => 'Syawal', 11 => 'Zulkaidah', 12 => 'Zulhijah',
];

/** Nama bulan Hijriah dalam huruf Arab. */
const HIJRIYAH_BULAN_ARAB = [
    1 => 'مُحَرَّم', 2 => 'صَفَر', 3 => 'رَبِيع الأَوَّل', 4 => 'رَبِيع الآخِر',
    5 => 'جُمَادَى الأُولَى', 6 => 'جُمَادَى الآخِرَة', 7 => 'رَجَب', 8 => 'شَعْبَان',
    9 => 'رَمَضَان', 10 => 'شَوَّال', 11 => 'ذُو القَعْدَة', 12 => 'ذُو الحِجَّة',
];

/** Nama hari (pekan dimulai Ahad, seperti kalender Indonesia). */
const HIJRIYAH_HARI = ['Ahad', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

/** Nama bulan Masehi singkat & panjang (tanpa bergantung pada locale server). */
const HIJRIYAH_MASEHI_SINGKAT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
                                 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const HIJRIYAH_MASEHI_PANJANG = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                                 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

/**
 * Hari besar Islam menurut tanggal Hijriah (tetap setiap tahun).
 * Kunci: bulan (1-12) → tanggal → [judul, singkat (untuk sel kalender), keterangan].
 */
function hijriyah_hari_besar_peta(): array
{
    return [
        1 => [
            1  => ['Tahun Baru Hijriah', 'Th. Baru', 'Awal tahun baru Hijriah.'],
            9  => ['Puasa Tasu\'a', 'Tasu\'a', 'Puasa sunah tanggal 9 Muharram.'],
            10 => ['Hari Asyura', 'Asyura', 'Puasa sunah tanggal 10 Muharram.'],
        ],
        3 => [
            12 => ['Maulid Nabi Muhammad SAW', 'Maulid', 'Maulid Nabi Muhammad SAW.'],
        ],
        7 => [
            27 => ['Isra Mikraj', 'Isra Mikraj', 'Isra Mikraj Nabi Muhammad SAW.'],
        ],
        8 => [
            15 => ['Nisfu Syaban', 'Nisfu Syaban', 'Malam Nisfu Syaban.'],
        ],
        9 => [
            1  => ['Awal Ramadan', 'Awal Ramadan', 'Hari pertama puasa Ramadan.'],
            17 => ['Nuzulul Quran', 'Nuzulul Quran', 'Turunnya Al-Qur\'an.'],
            27 => ['Lailatul Qadar', 'Lailatul Qadar', 'Malam ke-27 Ramadan (malam Lailatul Qadar).'],
        ],
        10 => [
            1 => ['Idul Fitri', 'Idul Fitri', 'Hari raya Idul Fitri, 1 Syawal.'],
        ],
        12 => [
            9  => ['Hari Arafah', 'Arafah', 'Hari Arafah, 9 Zulhijah.'],
            10 => ['Idul Adha', 'Idul Adha', 'Hari raya Idul Adha, 10 Zulhijah.'],
            11 => ['Hari Tasyrik', 'Tasyrik', 'Hari Tasyrik pertama (11 Zulhijah).'],
            12 => ['Hari Tasyrik', 'Tasyrik', 'Hari Tasyrik kedua (12 Zulhijah).'],
            13 => ['Hari Tasyrik', 'Tasyrik', 'Hari Tasyrik ketiga (13 Zulhijah).'],
        ],
    ];
}

/* ------------------------------------------------------------ Tabel Kemenag */

/**
 * Isi `inc/data/hijriyah.json` (dibaca sekali per permintaan).
 * @return array{bulan:array<string,array{mulai:string,hari:?int,urut:int}>, awal:array, akhir:array, sumber:string}
 */
function hijriyah_data(): array
{
    static $cache = null;
    if (is_array($cache)) {
        return $cache;
    }
    $cache = ['bulan' => [], 'awal' => ['h' => 0, 'm' => 1], 'akhir' => ['h' => 0, 'm' => 1], 'sumber' => ''];
    $berkas = __DIR__ . '/data/hijriyah.json';
    if (!is_file($berkas)) {
        return $cache;
    }
    $isi = json_decode((string)@file_get_contents($berkas), true);
    if (!is_array($isi) || empty($isi['bulan'])) {
        return $cache;
    }
    $urut = 0;
    foreach ($isi['bulan'] as $b) {
        $h = (int)($b['h'] ?? 0);
        $m = (int)($b['m'] ?? 0);
        $mulai = (string)($b['mulai'] ?? '');
        if ($h <= 0 || $m < 1 || $m > 12 || $mulai === '') {
            continue;
        }
        $cache['bulan'][$h . '-' . $m] = [
            'mulai' => $mulai,
            'hari'  => isset($b['hari']) ? (int)$b['hari'] : null,
            'urut'  => $urut++,
            'h'     => $h,
            'm'     => $m,
        ];
        if ($cache['awal']['h'] === 0) {
            $cache['awal'] = ['h' => $h, 'm' => $m];
        }
        $cache['akhir'] = ['h' => $h, 'm' => $m];
    }
    $cache['sumber'] = (string)($isi['sumber'] ?? '');
    return $cache;
}

/** Nama bulan Hijriah ke-1..12. */
function hijriyah_bulan_nama(int $m): string
{
    return HIJRIYAH_BULAN[$m] ?? '-';
}

/** Nama bulan Hijriah dalam huruf Arab. */
function hijriyah_bulan_arab(int $m): string
{
    return HIJRIYAH_BULAN_ARAB[$m] ?? '';
}

/** Nama hari (0 = Ahad … 6 = Sabtu). */
function hijriyah_hari_nama(int $w): string
{
    return HIJRIYAH_HARI[$w] ?? '';
}

/** Nama bulan Masehi ("Des" / "Desember"). */
function hijriyah_masehi_nama(int $m, bool $panjang = false): string
{
    if ($m < 1 || $m > 12) {
        return '-';
    }
    return $panjang ? HIJRIYAH_MASEHI_PANJANG[$m - 1] : HIJRIYAH_MASEHI_SINGKAT[$m - 1];
}

/** "10 Desember 2026" dari 'Y-m-d'. */
function hijriyah_masehi_teks(string $tanggal, bool $denganHari = false): string
{
    $ts = strtotime($tanggal);
    if ($ts === false) {
        return '-';
    }
    $teks = date('j', $ts) . ' ' . hijriyah_masehi_nama((int)date('n', $ts), true) . ' ' . date('Y', $ts);
    return $denganHari ? hijriyah_hari_nama((int)date('w', $ts)) . ', ' . $teks : $teks;
}

/** Benar bila bulan Hijriah itu ada pada tabel Kemenag. */
function hijriyah_ada(int $h, int $m): bool
{
    return isset(hijriyah_data()['bulan'][$h . '-' . $m]);
}

/**
 * Pastikan kategori "Kalender Hijriyah" ada di bilah sisi/halaman depan.
 *
 * Kategori ini semula hanya ada pada data pemilik; tanpa penjagaan ini instalasi baru
 * (atau data yang kategorinya terhapus) tidak punya jalan masuk ke kalender. Pemeriksaan
 * memakai SELECT lebih dahulu supaya tidak menulis apa pun pada permintaan biasa.
 */
function hijriyah_pastikan_kategori(): void
{
    static $sudah = false;
    if ($sudah) {
        return;
    }
    $sudah = true;
    $st = db()->prepare('SELECT COUNT(*) FROM kategori WHERE slug = ?');
    $st->execute([HIJRIYAH_SLUG_KATEGORI]);
    if ((int)$st->fetchColumn() > 0) {
        return;
    }
    $tambah = db()->prepare('INSERT OR IGNORE INTO kategori (nama, slug, ikon, keterangan, urutan, aktif)
                             VALUES (?,?,?,?,?,1)');
    $tambah->execute(['Kalender Hijriyah', HIJRIYAH_SLUG_KATEGORI, 'bulan',
                      'Kalender Hijriah Indonesia: kisi bulanan, tanggal hari ini, dan hari besar Islam.', 9]);
}

/** Tanggal Masehi awal bulan Hijriah menurut tabel Kemenag (null bila tidak ada). */
function hijriyah_mulai(int $h, int $m): ?string
{
    $b = hijriyah_data()['bulan'][$h . '-' . $m] ?? null;
    return $b['mulai'] ?? null;
}

/** Bulan Hijriah pertama & terakhir yang datanya tersedia (ketetapan Kemenag). */
function hijriyah_rentang(): array
{
    $d = hijriyah_data();
    return ['awal' => $d['awal'], 'akhir' => $d['akhir']];
}

/** Keterangan sumber data (untuk catatan di halaman). */
function hijriyah_sumber(): string
{
    $sumber = hijriyah_data()['sumber'];
    return $sumber !== '' ? $sumber : 'Kalender Hijriah Indonesia — Kementerian Agama RI';
}

/* --------------------------------------------------- Hisab cadangan (tabular) */

/** Masehi → Julian Day Number (hisab aritmetika). */
function hijriyah_jd_dari_masehi(int $y, int $m, int $d): int
{
    $a = intdiv(14 - $m, 12);
    $y2 = $y + 4800 - $a;
    $m2 = $m + 12 * $a - 3;
    return $d + intdiv(153 * $m2 + 2, 5) + 365 * $y2 + intdiv($y2, 4)
        - intdiv($y2, 100) + intdiv($y2, 400) - 32045;
}

/** Julian Day Number → Masehi [y, m, d]. */
function hijriyah_masehi_dari_jd(int $jd): array
{
    $a = $jd + 32044;
    $b = intdiv(4 * $a + 3, 146097);
    $c = $a - intdiv(146097 * $b, 4);
    $d = intdiv(4 * $c + 3, 1461);
    $e = $c - intdiv(1461 * $d, 4);
    $m = intdiv(5 * $e + 2, 153);
    $hari = $e - intdiv(153 * $m + 2, 5) + 1;
    $bulan = $m + 3 - 12 * intdiv($m, 10);
    $tahun = 100 * $b + $d - 4800 + intdiv($m, 10);
    return [$tahun, $bulan, $hari];
}

/**
 * Hisab tabular Hijriah (Kuwaiti) — CADANGAN saja untuk tanggal di luar tabel Kemenag.
 * @return array{0:int,1:int,2:int} [tahun, bulan, tanggal]
 */
function hijriyah_hisab_dari_masehi(int $y, int $m, int $d): array
{
    $l = hijriyah_jd_dari_masehi($y, $m, $d) - 1948440 + 10632;
    $n = intdiv($l - 1, 10631);
    $l = $l - 10631 * $n + 354;
    $j = intdiv(10985 - $l, 5316) * intdiv(50 * $l, 17719)
        + intdiv($l, 5670) * intdiv(43 * $l, 15238);
    $l = $l - intdiv(30 - $j, 15) * intdiv(17719 * $j, 50)
        - intdiv($j, 16) * intdiv(15238 * $j, 43) + 29;
    $bulan = intdiv(24 * $l, 709);
    $tanggal = $l - intdiv(709 * $bulan, 24);
    $tahun = 30 * $n + $j - 30;
    return [$tahun, $bulan, $tanggal];
}

/** Hisab tabular: awal satu bulan Hijriah dalam Julian Day Number. */
function hijriyah_hisab_jd_awal(int $h, int $m): int
{
    return intdiv(11 * $h + 3, 30) + 354 * $h + 30 * $m - intdiv($m - 1, 2) + 1 + 1948440 - 385;
}

/* ------------------------------------------------------ Informasi satu bulan */

/**
 * Rincian satu bulan Hijriah: awal (Masehi), panjang hari, dan tanda perkiraan.
 *
 * @return array{h:int,m:int,mulai:string,panjang:int,perkiraan:bool,panjang_perkiraan:bool}
 */
function hijriyah_bulan_info(int $h, int $m): array
{
    $tabel = hijriyah_data()['bulan'];
    $kunci = $h . '-' . $m;
    $bulanIni = $tabel[$kunci] ?? null;

    if ($bulanIni !== null) {
        $mulai = $bulanIni['mulai'];
        $panjang = $bulanIni['hari'];
        if ($panjang === null) {
            // Bulan terakhir pada tabel: panjangnya diturunkan dari hisab (ditandai perkiraan).
            $jd = hijriyah_hisab_jd_awal($m === 12 ? $h + 1 : $h, $m === 12 ? 1 : $m + 1);
            $jdIni = hijriyah_jd_dari_masehi(...array_map('intval', explode('-', $mulai)));
            return ['h' => $h, 'm' => $m, 'mulai' => $mulai, 'panjang' => $jd - $jdIni,
                    'perkiraan' => false, 'panjang_perkiraan' => true];
        }
        return ['h' => $h, 'm' => $m, 'mulai' => $mulai, 'panjang' => (int)$panjang,
                'perkiraan' => false, 'panjang_perkiraan' => false];
    }

    // Di luar jangkauan tabel → hisab tabular, ditandai perkiraan.
    $jd = hijriyah_hisab_jd_awal($h, $m);
    $jdBerikut = hijriyah_hisab_jd_awal($m === 12 ? $h + 1 : $h, $m === 12 ? 1 : $m + 1);
    [$y, $mm, $dd] = hijriyah_masehi_dari_jd($jd);
    return ['h' => $h, 'm' => $m,
            'mulai' => sprintf('%04d-%02d-%02d', $y, $mm, $dd),
            'panjang' => max(29, min(30, $jdBerikut - $jd)),
            'perkiraan' => true, 'panjang_perkiraan' => false];
}

/** Tanggal Masehi ('Y-m-d') untuk satu tanggal Hijriah; null bila tanggal di luar bulan. */
function hijriyah_ke_masehi(int $h, int $m, int $d): ?string
{
    $info = hijriyah_bulan_info($h, $m);
    if ($d < 1 || $d > $info['panjang']) {
        return null;
    }
    $ts = strtotime($info['mulai'] . ' +' . ($d - 1) . ' day');
    return $ts === false ? null : date('Y-m-d', $ts);
}

/**
 * Masehi → Hijriah. Memakai tabel Kemenag bila tanggalnya tercakup;
 * bila tidak, memakai hisab tabular dengan tanda `perkiraan = true`.
 *
 * @return array{h:int,m:int,hari:int,perkiraan:bool}
 */
function masehi_ke_hijri(int $y, int $m, int $d): array
{
    $tanggal = sprintf('%04d-%02d-%02d', $y, $m, $d);
    $ts = strtotime($tanggal);
    $tabel = hijriyah_data()['bulan'];

    // Cari bulan tabel yang memuat tanggal ini.
    $kandidat = null;
    foreach ($tabel as $b) {
        if ($b['mulai'] <= $tanggal) {
            $kandidat = $b;
        } else {
            break;
        }
    }
    if ($kandidat !== null) {
        $selisih = (int)round(($ts - strtotime($kandidat['mulai'])) / 86400);
        $panjang = $kandidat['hari'];
        if ($panjang === null) {
            $info = hijriyah_bulan_info($kandidat['h'], $kandidat['m']);
            $panjang = $info['panjang'];
        }
        if ($selisih >= 0 && $selisih < (int)$panjang) {
            return ['h' => $kandidat['h'], 'm' => $kandidat['m'], 'hari' => $selisih + 1, 'perkiraan' => false];
        }
    }

    [$hh, $mm, $dd] = hijriyah_hisab_dari_masehi($y, $m, $d);
    return ['h' => $hh, 'm' => $mm, 'hari' => $dd, 'perkiraan' => true];
}

/** Tanggal Hijriah hari ini (menurut jam server, zona aplikasi). */
function hijriyah_hari_ini(?string $tanggal = null): array
{
    $tanggal = $tanggal ?? date('Y-m-d');
    $ts = strtotime($tanggal) ?: time();
    $hasil = masehi_ke_hijri((int)date('Y', $ts), (int)date('n', $ts), (int)date('j', $ts));
    $hasil['masehi'] = date('Y-m-d', $ts);
    $hasil['minggu'] = (int)date('w', $ts);
    return $hasil;
}

/** "12 Rajab 1448 H" */
function hijriyah_tanggal_teks(int $h, int $m, int $d, bool $denganTahun = true): string
{
    return $d . ' ' . hijriyah_bulan_nama($m) . ($denganTahun ? ' ' . $h . ' H' : '');
}

/** "Rajab 1448 H" */
function hijriyah_bulan_teks(int $h, int $m): string
{
    return hijriyah_bulan_nama($m) . ' ' . $h . ' H';
}

/* ------------------------------------------------------------- Kisi kalender */

/**
 * Isi kisi kalender satu bulan Hijriah (pekan dimulai Ahad).
 *
 * @return array{h:int,m:int,kosong:int,sel:array<int,array>,info:array}
 */
function hijriyah_kisi(int $h, int $m): array
{
    $info = hijriyah_bulan_info($h, $m);
    $besar = hijriyah_hari_besar_peta();
    $ts = strtotime($info['mulai']);
    $kosong = (int)date('w', $ts);   // 0 = Ahad
    $sel = [];
    for ($d = 1; $d <= $info['panjang']; $d++) {
        $tgl = date('Y-m-d', strtotime($info['mulai'] . ' +' . ($d - 1) . ' day'));
        $tglTs = strtotime($tgl);
        $sel[] = [
            'hari'       => $d,
            'masehi'     => $tgl,
            'tgl_masehi' => (int)date('j', $tglTs),
            'bln_masehi' => (int)date('n', $tglTs),
            'minggu'     => (int)date('w', $tglTs),
            'besar'      => $besar[$m][$d] ?? null,
            'hari_ini'   => $tgl === date('Y-m-d'),
        ];
    }
    return ['h' => $h, 'm' => $m, 'kosong' => $kosong, 'sel' => $sel, 'info' => $info];
}

/** Daftar hari besar pada satu bulan Hijriah. */
function hijriyah_hari_besar_bulan(int $h, int $m): array
{
    $peta = hijriyah_hari_besar_peta()[$m] ?? [];
    $info = hijriyah_bulan_info($h, $m);
    $hasil = [];
    foreach ($peta as $d => $b) {
        if ($d > $info['panjang']) {
            continue;
        }
        $hasil[] = [
            'tanggal' => (int)$d,
            'masehi'  => hijriyah_ke_masehi($h, $m, (int)$d),
            'judul'   => (string)$b[0],
            'singkat' => (string)$b[1],
            'ket'     => (string)$b[2],
        ];
    }
    return $hasil;
}

/** Daftar hari besar sepanjang satu tahun Hijriah (12 bulan). */
function hijriyah_hari_besar_tahun(int $h): array
{
    $hasil = [];
    for ($m = 1; $m <= 12; $m++) {
        foreach (hijriyah_hari_besar_bulan($h, $m) as $b) {
            $b['bulan'] = $m;
            $hasil[] = $b;
        }
    }
    return $hasil;
}

/** Bulan Hijriah berikutnya / sebelumnya. */
function hijriyah_bulan_geser(int $h, int $m, int $langkah): array
{
    $total = $h * 12 + ($m - 1) + $langkah;
    return ['h' => intdiv($total, 12), 'm' => ($total % 12) + 1];
}

/** Nama hari pasaran (kalender Jawa, siklus 5 hari). */
const HIJRIYAH_PASARAN = ['Legi', 'Pahing', 'Pon', 'Wage', 'Kliwon'];

/**
 * Tanggal jangkar pasaran: 1 Desember 2026 = Pahing.
 * Dicocokkan dengan kalender Indonesia (Des 2026 Pahing, Jan 2026 Pon, Jul 2027 Wage).
 */
const HIJRIYAH_PASARAN_JANGKAR = '2026-12-01';
const HIJRIYAH_PASARAN_JANGKAR_INDEKS = 1;

/** Nama pasaran satu tanggal Masehi ('Y-m-d'). */
function hijriyah_pasaran(string $tanggal): string
{
    $ts = strtotime(substr($tanggal, 0, 10));
    if ($ts === false) {
        return '';
    }
    [$j] = array_map('intval', explode('-', date('Y-n-j', $ts)));
    // Selisih hari Masehi (tanpa Julian Day buatan sendiri) memakai selisih timestamp tengah malam.
    $jd = (int)round(($ts - strtotime('1970-01-01')) / 86400);
    $jangkar = (int)round((strtotime(HIJRIYAH_PASARAN_JANGKAR) - strtotime('1970-01-01')) / 86400);
    $selisih = (($jd - $jangkar) % 5 + 5) % 5;
    $indeks = (HIJRIYAH_PASARAN_JANGKAR_INDEKS + $selisih) % 5;
    return HIJRIYAH_PASARAN[$indeks];
}

/** Angka Latin → angka Arab-Indic (dipakai menampilkan tanggal Hijriah pada kisi Masehi). */
function hijriyah_angka_arab(int $angka): string
{
    return strtr((string)$angka, [
        '0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤',
        '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩',
    ]);
}

/** Jumlah hari dalam satu bulan Masehi. */
function hijriyah_masehi_panjang(int $t, int $b): int
{
    $ts = strtotime(sprintf('%04d-%02d-01', $t, $b));
    return $ts === false ? 30 : (int)date('t', $ts);
}

/**
 * Satu sel kisi kalender Masehi: tanggal Masehi + tanggal Hijriah + pasaran + hari besar.
 *
 * @param array<int,array<int,array>> $besar peta hari besar (hijriyah_hari_besar_peta())
 */
function hijriyah_sel_masehi(string $tanggal, bool $luar, array $besar): array
{
    $ts = strtotime($tanggal) ?: time();
    $h = masehi_ke_hijri((int)date('Y', $ts), (int)date('n', $ts), (int)date('j', $ts));
    return [
        'masehi'          => date('Y-m-d', $ts),
        'tanggal'         => (int)date('j', $ts),
        'bulan_masehi'    => (int)date('n', $ts),
        'minggu'          => (int)date('w', $ts),
        'hijriah'         => (int)$h['hari'],
        'hijriah_bulan'   => (int)$h['m'],
        'hijriah_tahun'   => (int)$h['h'],
        'hijriah_arab'    => hijriyah_angka_arab((int)$h['hari']),
        'hijriah_perkiraan' => (bool)$h['perkiraan'],
        'pasaran'         => hijriyah_pasaran($tanggal),
        'besar'           => $besar[(int)$h['m']][(int)$h['hari']] ?? null,
        'hari_ini'        => date('Y-m-d', $ts) === date('Y-m-d'),
        'luar'            => $luar,
    ];
}

/**
 * Kisi kalender satu BULAN MASEHI (pekan dimulai Ahad) — bentuk yang dipakai kalender halaman
 * publik: tanggal Masehi sebagai angka besar, tanggal Hijriah sebagai angka Arab kecil, plus
 * nama pasaran. Sel awal/akhir bulan tetangga ikut dicetak (ditandai `luar`).
 *
 * @return array{t:int,b:int,panjang:int,kosong:int,sel:array<int,array>}
 */
function hijriyah_kisi_masehi(int $t, int $b): array
{
    $besar = hijriyah_hari_besar_peta();
    $mulai = sprintf('%04d-%02d-01', $t, $b);
    $panjang = hijriyah_masehi_panjang($t, $b);
    $kosong = (int)date('w', strtotime($mulai));
    $sel = [];

    for ($i = $kosong; $i > 0; $i--) {
        $sel[] = hijriyah_sel_masehi(date('Y-m-d', strtotime($mulai . ' -' . $i . ' day')), true, $besar);
    }
    for ($d = 1; $d <= $panjang; $d++) {
        $sel[] = hijriyah_sel_masehi(sprintf('%04d-%02d-%02d', $t, $b, $d), false, $besar);
    }
    $sisa = (7 - (count($sel) % 7)) % 7;
    $terakhir = sprintf('%04d-%02d-%02d', $t, $b, $panjang);
    for ($i = 1; $i <= $sisa; $i++) {
        $sel[] = hijriyah_sel_masehi(date('Y-m-d', strtotime($terakhir . ' +' . $i . ' day')), true, $besar);
    }

    return ['t' => $t, 'b' => $b, 'panjang' => $panjang, 'kosong' => $kosong, 'sel' => $sel];
}

/**
 * Bulan-bulan Hijriah yang dilewati satu bulan Masehi (1 atau 2 bulan).
 *
 * @return array<int,array{h:int,m:int,mulai:string,akhir:string,panjang:int}>
 */
function hijriyah_bulan_dalam_masehi(int $t, int $b): array
{
    $awal = sprintf('%04d-%02d-01', $t, $b);
    $akhir = sprintf('%04d-%02d-%02d', $t, $b, hijriyah_masehi_panjang($t, $b));
    $a = masehi_ke_hijri((int)substr($awal, 0, 4), (int)substr($awal, 5, 2), (int)substr($awal, 8, 2));
    $z = masehi_ke_hijri((int)substr($akhir, 0, 4), (int)substr($akhir, 5, 2), (int)substr($akhir, 8, 2));

    $hasil = [];
    $h = (int)$a['h'];
    $m = (int)$a['m'];
    while (true) {
        $info = hijriyah_bulan_info($h, $m);
        $hasil[] = [
            'h'      => $h,
            'm'      => $m,
            'mulai'  => $info['mulai'],
            'akhir'  => hijriyah_ke_masehi($h, $m, $info['panjang']) ?? $info['mulai'],
            'panjang' => $info['panjang'],
            'perkiraan' => $info['perkiraan'],
        ];
        if ($h === (int)$z['h'] && $m === (int)$z['m']) {
            break;
        }
        $lanjut = hijriyah_bulan_geser($h, $m, 1);
        $h = (int)$lanjut['h'];
        $m = (int)$lanjut['m'];
        if (count($hasil) > 3) {
            break;   // pengaman
        }
    }
    return $hasil;
}

/**
 * Hari besar Islam yang jatuh pada satu bulan Masehi, urut tanggal.
 *
 * @return array<int,array{tanggal:int,masehi:string,judul:string,singkat:string,ket:string,bulan:int,tahun:int}>
 */
function hijriyah_hari_besar_masehi(int $t, int $b): array
{
    $awalan = sprintf('%04d-%02d-', $t, $b);
    $hasil = [];
    foreach (hijriyah_bulan_dalam_masehi($t, $b) as $bln) {
        foreach (hijriyah_hari_besar_bulan($bln['h'], $bln['m']) as $hb) {
            if (str_starts_with((string)$hb['masehi'], $awalan)) {
                $hb['bulan'] = $bln['m'];
                $hb['tahun'] = $bln['h'];
                $hasil[] = $hb;
            }
        }
    }
    usort($hasil, static fn(array $x, array $y): int => strcmp((string)$x['masehi'], (string)$y['masehi']));
    return $hasil;
}

/** Julukan "Jumadil Akhir – Rajab 1448" untuk kepala kalender satu bulan Masehi. */
function hijriyah_julukan_masehi(int $t, int $b): string
{
    $bulan = hijriyah_bulan_dalam_masehi($t, $b);
    if (!$bulan) {
        return '';
    }
    $depan = $bulan[0];
    $belakang = $bulan[count($bulan) - 1];
    if (count($bulan) === 1) {
        return hijriyah_bulan_teks((int)$depan['h'], (int)$depan['m']);
    }
    if ((int)$depan['h'] === (int)$belakang['h']) {
        return hijriyah_bulan_nama((int)$depan['m']) . ' – ' . hijriyah_bulan_teks((int)$belakang['h'], (int)$belakang['m']);
    }
    return hijriyah_bulan_teks((int)$depan['h'], (int)$depan['m']) . ' – ' . hijriyah_bulan_teks((int)$belakang['h'], (int)$belakang['m']);
}

/**
 * Bulan Masehi yang tampil, dari parameter:
 *  - ?hj=<tahun Hijriah>-<bulan Hijriah>  → bulan Masehi yang memuat tanggal 1 bulan itu,
 *  - ?t=<tahun Masehi>&b=<bulan Masehi 1-12> → bulan Masehi langsung,
 *  - tanpa parameter → bulan Masehi hari ini.
 *
 * @return array{t:int,b:int,asal:string}
 */
function hijriyah_permintaan_masehi(): array
{
    $ini = hijriyah_hari_ini();
    $tIni = (int)substr((string)$ini['masehi'], 0, 4);
    $bIni = (int)substr((string)$ini['masehi'], 5, 2);

    $hj = trim((string)($_GET['hj'] ?? ''));
    if ($hj !== '' && preg_match('/^(\d{1,4})-(\d{1,2})$/', $hj, $m)) {
        $h = (int)$m[1];
        $bl = (int)$m[2];
        if ($h > 0 && $bl >= 1 && $bl <= 12) {
            $mulai = hijriyah_bulan_info($h, $bl)['mulai'];
            return ['t' => (int)substr($mulai, 0, 4), 'b' => (int)substr($mulai, 5, 2), 'asal' => 'hijriah'];
        }
    }

    $t = (int)($_GET['t'] ?? 0);
    $b = (int)($_GET['b'] ?? 0);
    if ($t >= 1900 && $t <= 2200 && $b >= 1 && $b <= 12) {
        return ['t' => $t, 'b' => $b, 'asal' => 'masehi'];
    }
    return ['t' => $tIni, 'b' => $bIni, 'asal' => 'ini'];
}

/** Bulan Hijriah yang tampil dari parameter ?h= & ?b= (bawaan: bulan ini). */
function hijriyah_permintaan(): array
{
    $ini = hijriyah_hari_ini();
    $h = (int)($_GET['h'] ?? 0);
    $m = (int)($_GET['b'] ?? 0);
    if ($h < 1 || $m < 1 || $m > 12) {
        return ['h' => (int)$ini['h'], 'm' => (int)$ini['m']];
    }
    return ['h' => $h, 'm' => $m];
}
