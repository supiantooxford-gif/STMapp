<?php
/**
 * Tampilan KALENDER HIJRIYAH — bentuk seperti contoh pemilik:
 * satu kartu kalender BULAN MASEHI (judul "Desember 2026", julukan bulan Hijriah di bawahnya),
 * tiap sel berisi tanggal Masehi (angka besar), tanggal Hijriah (angka Arab kecil), nama pasaran,
 * dan titik penanda hari besar Islam. Hari ini disorot, Ahad berwarna merah.
 *
 * Dipakai dua halaman sekaligus supaya rupanya selalu sama:
 *  - `kalender.php` (halaman penuh), dan
 *  - `kategori.php?k=kalender-hijriyah` (menu Kalender Hijriyah pada bilah sisi).
 *
 * Awal bulan Hijriah diambil dari modul `inc/hijriyah.php` (tabel Kalender Hijriah Indonesia /
 * Kemenag RI). Jangan menghitung sendiri di halaman.
 *
 * Hari libur nasional diambil dari modul `inc/libur.php` (Keppres No. 8 Tahun 2024 + SKB 3
 * Menteri). Tanggal yang jatuh pada hari libur nasional dicetak MERAH.
 */

require_once __DIR__ . '/libur.php';

/** Alamat dasar tautan navigasi bulan (diisi pemanggil bila bukan kalender.php). */
function kalender_dasar(): string
{
    return $GLOBALS['kalender_dasar'] ?? 'kalender.php';
}

/** Tautan menuju satu bulan Masehi pada halaman yang sedang dipakai. */
function kalender_tautan(int $t, int $b): string
{
    $dasar = kalender_dasar();
    return $dasar . (strpos($dasar, '?') === false ? '?' : '&') . 't=' . $t . '&b=' . $b;
}

/** Tautan menuju bulan Masehi yang memuat tanggal 1 satu bulan Hijriah. */
function kalender_tautan_hijriah(int $h, int $m): string
{
    $dasar = kalender_dasar();
    return $dasar . (strpos($dasar, '?') === false ? '?' : '&') . 'hj=' . $h . '-' . $m;
}

/** Tahun Masehi yang ditawarkan pemilih: seluruh jangkauan tabel Kemenag ± 1 tahun. */
function kalender_pilihan_tahun_masehi(): array
{
    $rentang = hijriyah_rentang();
    $awal = (int)substr((string)hijriyah_bulan_info((int)$rentang['awal']['h'], (int)$rentang['awal']['m'])['mulai'], 0, 4);
    $akhir = (int)substr((string)hijriyah_bulan_info((int)$rentang['akhir']['h'], (int)$rentang['akhir']['m'])['mulai'], 0, 4);
    $tahun = [];
    for ($t = max(1900, $awal - 1); $t <= $akhir + 1; $t++) {
        $tahun[] = $t;
    }
    return $tahun;
}

/** Tahun Hijriah yang ditawarkan pemilih. */
function kalender_pilihan_tahun_hijriah(): array
{
    $rentang = hijriyah_rentang();
    $awal = max(1, (int)$rentang['awal']['h']);
    $akhir = max($awal, (int)$rentang['akhir']['h']);
    $tahun = [];
    for ($h = $awal; $h <= $akhir; $h++) {
        $tahun[] = $h;
    }
    return $tahun;
}

/** Aksi formulir pemilih bulan (tanpa kueri), plus isian tersembunyi yang diperlukan. */
function kalender_form_aksi(): string
{
    return explode('?', kalender_dasar())[0];
}

/**
 * Isi halaman kalender untuk satu bulan Masehi.
 */
function kalender_isi(int $t, int $b): void
{
    $kisi = hijriyah_kisi_masehi($t, $b);
    $hariIni = hijriyah_hari_ini();
    $bulanHijriah = hijriyah_bulan_dalam_masehi($t, $b);
    $besarBulan = hijriyah_hari_besar_masehi($t, $b);
    $sebelum = $b === 1 ? ['t' => $t - 1, 'b' => 12] : ['t' => $t, 'b' => $b - 1];
    $sesudah = $b === 12 ? ['t' => $t + 1, 'b' => 1] : ['t' => $t, 'b' => $b + 1];
    $inilagi = ((int)substr((string)$hariIni['masehi'], 0, 4) === $t && (int)substr((string)$hariIni['masehi'], 5, 2) === $b);
    $adaPerkiraan = false;
    foreach ($kisi['sel'] as $sel) {
        if (!$sel['luar'] && $sel['hijriah_perkiraan']) {
            $adaPerkiraan = true;
            break;
        }
    }
    $julukan = hijriyah_julukan_masehi($t, $b);
    $liburBulan = libur_bulan($t, $b);
    $liburPeta = [];
    foreach ($liburBulan as $lb) {
        $liburPeta[(string)$lb['tanggal']][] = (string)$lb['judul'];
    }
    ?>
<div class="kalender" id="kalenderHijriyah">

    <section class="kal-kartu kal-utama">
        <div class="kal-kepala">
            <a class="kal-panah kal-panah-kiri" href="<?= e(kalender_tautan((int)$sebelum['t'], (int)$sebelum['b'])) ?>"
               title="Bulan sebelumnya" aria-label="Bulan sebelumnya">
                <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor"
                     stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 5-7 7 7 7"/></svg>
            </a>
            <div class="kal-judul">
                <h2><?= e(hijriyah_masehi_nama($b, true) . ' ' . $t) ?></h2>
                <p class="kal-sub"><?= e($julukan) ?></p>
            </div>
            <a class="kal-panah kal-panah-kanan" href="<?= e(kalender_tautan((int)$sesudah['t'], (int)$sesudah['b'])) ?>"
               title="Bulan berikutnya" aria-label="Bulan berikutnya">
                <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor"
                     stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
            </a>
        </div>

        <div class="kal-alat">
            <div class="kal-ini" id="kalHariIni">
                <span class="kal-ini-label"><?= ikon('bulan', 14) ?> Hari ini</span>
                <strong><?= e(hijriyah_tanggal_teks((int)$hariIni['h'], (int)$hariIni['m'], (int)$hariIni['hari'])) ?></strong>
                <span class="kal-ini-masehi"><?= e(hijriyah_masehi_teks((string)$hariIni['masehi'], true)) ?></span>
                <?php if (!$inilagi): ?>
                    <a class="kal-ini-tautan" href="<?= e(kalender_tautan((int)substr((string)$hariIni['masehi'], 0, 4), (int)substr((string)$hariIni['masehi'], 5, 2))) ?>">Buka bulan ini</a>
                <?php endif; ?>
            </div>

            <form class="kal-pilih" method="get" action="<?= e(kalender_form_aksi()) ?>">
                <?php if (strpos(kalender_dasar(), 'k=') !== false): ?>
                    <input type="hidden" name="k" value="<?= e(HIJRIYAH_SLUG_KATEGORI) ?>">
                <?php endif; ?>
                <label class="kal-pilih-label">
                    <span>Bulan Masehi</span>
                    <select name="b" aria-label="Pilih bulan Masehi">
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                            <option value="<?= $i ?>"<?= $i === $b ? ' selected' : '' ?>><?= e(hijriyah_masehi_nama($i, true)) ?></option>
                        <?php endfor; ?>
                    </select>
                </label>
                <label class="kal-pilih-label">
                    <span>Tahun Masehi</span>
                    <select name="t" aria-label="Pilih tahun Masehi">
                        <?php foreach (kalender_pilihan_tahun_masehi() as $th): ?>
                            <option value="<?= (int)$th ?>"<?= (int)$th === $t ? ' selected' : '' ?>><?= (int)$th ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <button class="kal-pilih-tombol" type="submit">Tampilkan</button>
            </form>

            <form class="kal-pilih kal-pilih-hijriah" method="get" action="<?= e(kalender_form_aksi()) ?>">
                <?php if (strpos(kalender_dasar(), 'k=') !== false): ?>
                    <input type="hidden" name="k" value="<?= e(HIJRIYAH_SLUG_KATEGORI) ?>">
                <?php endif; ?>
                <input type="hidden" name="hj" value="" id="kalHjKirim">
                <label class="kal-pilih-label">
                    <span>Ke bulan Hijriah</span>
                    <select id="kalHjBulan" aria-label="Pilih bulan Hijriah">
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                            <option value="<?= $i ?>"<?= $i === (int)$bulanHijriah[0]['m'] ? ' selected' : '' ?>><?= e(hijriyah_bulan_nama($i)) ?></option>
                        <?php endfor; ?>
                    </select>
                </label>
                <label class="kal-pilih-label">
                    <span>Tahun</span>
                    <select id="kalHjTahun" aria-label="Pilih tahun Hijriah">
                        <?php foreach (kalender_pilihan_tahun_hijriah() as $th): ?>
                            <option value="<?= (int)$th ?>"<?= (int)$th === (int)$bulanHijriah[0]['h'] ? ' selected' : '' ?>><?= (int)$th ?> H</option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <button class="kal-pilih-tombol tombol-garis" type="submit">Buka</button>
            </form>
        </div>

        <div class="kal-pekan" aria-hidden="true">
            <?php foreach (HIJRIYAH_HARI as $i => $namaHari): ?>
                <span class="<?= $i === 0 ? 'kal-pekan-ahad' : '' ?>"><?= e($namaHari) ?></span>
            <?php endforeach; ?>
        </div>

        <div class="kal-kisi" id="kalKisi" role="table" aria-label="Kalender <?= e(hijriyah_masehi_nama($b, true) . ' ' . $t) ?>">
            <?php foreach ($kisi['sel'] as $sel): ?>
                <?php
                $kelas = ['kal-sel'];
                if ($sel['luar']) {
                    $kelas[] = 'kal-sel-luar';
                }
                if ($sel['minggu'] === 0) {
                    $kelas[] = 'kal-sel-ahad';
                }
                if ($sel['hari_ini']) {
                    $kelas[] = 'kal-sel-ini';
                }
                if ($sel['besar'] !== null && !$sel['luar']) {
                    $kelas[] = 'kal-sel-besar';
                }
                $liburSel = $sel['luar'] ? [] : ($liburPeta[(string)$sel['masehi']] ?? []);
                if ($liburSel) {
                    $kelas[] = 'kal-sel-libur';
                }
                $judul = hijriyah_tanggal_teks((int)$sel['hijriah_tahun'], (int)$sel['hijriah_bulan'], (int)$sel['hijriah'])
                    . ' — ' . hijriyah_masehi_teks((string)$sel['masehi'], true)
                    . ' — ' . $sel['pasaran']
                    . ($sel['besar'] !== null ? ' — ' . $sel['besar'][0] : '')
                    . ($liburSel ? ' — Libur nasional: ' . implode(', ', $liburSel) : '');
                ?>
                <div class="<?= e(implode(' ', $kelas)) ?>" role="cell" title="<?= e($judul) ?>"
                     data-masehi="<?= e($sel['masehi']) ?>"
                     <?php if ($liburSel): ?>data-libur="<?= e(implode('|', $liburSel)) ?>"<?php endif; ?>
                     data-hijriah="<?= (int)$sel['hijriah'] ?>"
                     data-hijriah-bulan="<?= (int)$sel['hijriah_bulan'] ?>"
                     data-pasaran="<?= e($sel['pasaran']) ?>">
                    <span class="kal-angka">
                        <span class="kal-hj" lang="ar" aria-hidden="true"><?= e($sel['hijriah_arab']) ?></span>
                        <span class="kal-tgl"><?= (int)$sel['tanggal'] ?></span>
                    </span>
                    <span class="kal-pasaran"><?= e($sel['pasaran']) ?></span>
                    <?php if ($sel['besar'] !== null && !$sel['luar']): ?>
                        <span class="kal-titik" aria-label="<?= e($sel['besar'][0]) ?>"></span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="kal-legenda">
            <span><i class="kal-tanda kal-tanda-ini" aria-hidden="true"></i> Hari ini</span>
            <span><i class="kal-tanda kal-tanda-libur" aria-hidden="true">17</i> Libur nasional</span>
            <span><i class="kal-tanda kal-tanda-titik" aria-hidden="true"></i> Hari besar Islam</span>
            <span><i class="kal-tanda kal-tanda-ahad" aria-hidden="true"></i> Ahad</span>
            <span class="kal-legenda-hj" lang="ar" aria-hidden="true">٢٩</span><span class="kal-legenda-ket">tanggal Hijriah</span>
        </div>

        <?php if ($adaPerkiraan): ?>
            <p class="kal-catat-perkiraan" id="kalPerkiraan">
                <?= ikon('info', 14) ?>
                Sebagian tanggal Hijriah pada bulan ini di luar jangkauan data ketetapan Kemenag, jadi
                ditampilkan sebagai <strong>perkiraan hisab</strong>.
            </p>
        <?php endif; ?>
    </section>

    <div class="kal-bawah">
        <section class="kal-kartu kal-libur">
            <h3><?= ikon('bendera', 17) ?> Hari Libur Nasional — <?= e(hijriyah_masehi_nama($b, true) . ' ' . $t) ?></h3>
            <?php if (!$liburBulan): ?>
                <p class="kal-kosong">Tidak ada hari libur nasional pada bulan ini.</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($liburBulan as $lb): ?>
                        <li<?= $lb['perkiraan'] ? ' class="kal-libur-perkiraan"' : '' ?>>
                            <span class="kal-libur-tanggal"><?= (int)substr((string)$lb['tanggal'], 8, 2) ?></span>
                            <span class="kal-libur-isi">
                                <strong><?= e($lb['judul']) ?></strong>
                                <small><?= e(hijriyah_hari_nama((int)date('w', strtotime((string)$lb['tanggal']))) . ', ' . hijriyah_masehi_teks((string)$lb['tanggal'])) ?><?= $lb['perkiraan'] ? ' · perkiraan hisab' : '' ?> · <span class="kal-libur-jenis"><?= e(libur_jenis_teks((string)$lb['jenis'])) ?></span></small>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <?php if (!libur_tahunan_ada($t)): ?>
                <p class="kal-kosong kal-catat-kecil" id="kalLiburCatatan">
                    Tanggal Tahun Baru Imlek, Hari Suci Nyepi, dan Hari Raya Waisak ditetapkan setiap
                    tahun lewat SKB 3 Menteri, jadi untuk tahun <?= (int)$t ?> belum dapat dicantumkan.
                </p>
            <?php endif; ?>
        </section>

        <section class="kal-kartu kal-hari-besar">
            <h3><?= ikon('bintang', 17) ?> Hari Besar Islam — <?= e(hijriyah_masehi_nama($b, true) . ' ' . $t) ?></h3>
            <?php if (!$besarBulan): ?>
                <p class="kal-kosong">Tidak ada hari besar Islam pada bulan ini.</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($besarBulan as $hb): ?>
                        <li>
                            <span class="kal-hb-tanggal"><?= (int)$hb['tanggal'] ?></span>
                            <span class="kal-hb-isi">
                                <strong><?= e($hb['judul']) ?></strong>
                                <small><?= e(hijriyah_tanggal_teks((int)$hb['tahun'], (int)$hb['bulan'], (int)$hb['tanggal']) . ' · ' . $hb['ket']) ?></small>
                            </span>
                            <span class="kal-hb-masehi"><?= e(hijriyah_masehi_teks((string)$hb['masehi'])) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="kal-kartu kal-bulan-hijriah">
            <h3><?= ikon('kalender', 17) ?> Bulan Hijriah pada <?= e(hijriyah_masehi_nama($b, true) . ' ' . $t) ?></h3>
            <ul>
                <?php foreach ($bulanHijriah as $bln): ?>
                    <li>
                        <a href="<?= e(kalender_tautan_hijriah((int)$bln['h'], (int)$bln['m'])) ?>">
                            <span class="kal-hb-bulan"><?= e(hijriyah_bulan_teks((int)$bln['h'], (int)$bln['m'])) ?></span>
                            <strong><?= e(hijriyah_masehi_teks((string)$bln['mulai']) . ' – ' . hijriyah_masehi_teks((string)$bln['akhir'])) ?></strong>
                            <small><?= (int)$bln['panjang'] ?> hari</small>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="kal-kosong kal-catat-kecil">
                Awal bulan diambil dari Kalender Hijriah Indonesia (Kemenag RI), bukan hasil hitung sendiri.
            </p>
        </section>
    </div>

    <p class="kal-sumber" id="kalSumber">
        <?= ikon('info', 15) ?>
        <span>
            Awal bulan mengikuti <strong><?= e(hijriyah_sumber()) ?></strong> — bukan rumus hisab.
            Angka kecil di tiap sel adalah tanggal Hijriah; nama di bawahnya adalah
            <strong>pasaran</strong> (kalender Jawa). Pergantian tanggal Hijriah dimulai saat
            <strong>maghrib</strong>, jadi kisi ini menghitung per hari Masehi.
            Hari libur nasional mengikuti <strong><?= e(libur_sumber()) ?></strong>; tanggalnya
            yang jatuh pada hari libur dicetak <strong>merah</strong>.
        </span>
    </p>
</div>
<script>
/* Gabungkan pilihan bulan + tahun Hijriah menjadi ?hj=<tahun>-<bulan> saat formulir dikirim. */
(function () {
    var form = document.querySelector('.kal-pilih-hijriah');
    if (!form) { return; }
    form.addEventListener('submit', function () {
        var b = document.getElementById('kalHjBulan');
        var t = document.getElementById('kalHjTahun');
        var kirim = document.getElementById('kalHjKirim');
        if (b && t && kirim) { kirim.value = t.value + '-' + b.value; }
    });
})();
</script>
    <?php
}
