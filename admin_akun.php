<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/admin_layout.php';
require_login();

$u = user_saat_ini();
$galat = '';
$nama = (string)$u['nama'];
$username = (string)$u['username'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $nama = trim((string)($_POST['nama'] ?? ''));
    $username = trim((string)($_POST['username'] ?? ''));
    $lama = (string)($_POST['sandi_lama'] ?? '');
    $baru = (string)($_POST['sandi_baru'] ?? '');
    $ulang = (string)($_POST['sandi_ulang'] ?? '');

    if (panjang_teks($nama) < 3) {
        $galat = 'Nama wajib diisi minimal 3 huruf.';
    } elseif (!preg_match('/^[A-Za-z0-9._-]{3,32}$/', $username)) {
        $galat = 'Nama pengguna 3–32 karakter, hanya huruf, angka, titik, garis bawah, atau strip.';
    } else {
        $st = db()->prepare('SELECT COUNT(*) FROM users WHERE username = ? AND id <> ?');
        $st->execute([$username, (int)$u['id']]);
        if ((int)$st->fetchColumn() > 0) {
            $galat = 'Nama pengguna itu sudah dipakai.';
        }
    }

    if ($galat === '' && $baru !== '') {
        if (!password_verify($lama, (string)$u['sandi'])) {
            $galat = 'Kata sandi saat ini tidak sesuai.';
        } elseif (panjang_teks($baru) < 8) {
            $galat = 'Kata sandi baru minimal 8 karakter.';
        } elseif ($baru !== $ulang) {
            $galat = 'Ulangi kata sandi baru dengan tepat sama.';
        }
    }

    if ($galat === '') {
        db()->prepare('UPDATE users SET nama = ?, username = ? WHERE id = ?')->execute([$nama, $username, (int)$u['id']]);
        if ($baru !== '') {
            db()->prepare('UPDATE users SET sandi = ? WHERE id = ?')
                ->execute([password_hash($baru, PASSWORD_DEFAULT), (int)$u['id']]);
            catat_admin('ganti-sandi', 'Kata sandi panel diperbarui');
        }
        catat_admin('ubah-akun', 'Data akun diperbarui');
        flash('Data akun diperbarui' . ($baru !== '' ? ' beserta kata sandi baru.' : '.'));
        redirect('admin_akun.php');
    }
}

admin_atas('Akun Saya', 'Ubah nama, nama pengguna, dan kata sandi panel', 'akun');
?>
<?= flash_tampil() ?>
<?php if ($galat !== ''): ?><div class="alert alert-gagal"><?= e($galat) ?></div><?php endif; ?>
<?= admin_peringatan_sandi() ?>

<div class="kartu">
    <div class="kartu-judul">
        <div>
            <h2>Data Akun Super Admin</h2>
            <p>Akun ini satu-satunya yang dapat mengisi bacaan.</p>
        </div>
    </div>
    <form method="post" action="admin_akun.php">
        <?= csrf_field() ?>
        <div class="form-kisi">
            <div class="form-baris">
                <label for="nama">Nama Lengkap</label>
                <input class="isian" type="text" id="nama" name="nama" value="<?= e($nama) ?>" required maxlength="80">
            </div>
            <div class="form-baris">
                <label for="username">Nama Pengguna</label>
                <input class="isian" type="text" id="username" name="username" value="<?= e($username) ?>" required maxlength="32">
            </div>
        </div>

        <h3 style="margin:26px 0 12px">Ganti Kata Sandi</h3>
        <p style="font-size:.84rem;color:var(--tinta-3);margin-bottom:14px">Kosongkan bagian ini bila tidak ingin mengganti kata sandi.</p>
        <div class="form-kisi">
            <div class="form-baris">
                <label for="sandi_lama">Kata Sandi Saat Ini</label>
                <input class="isian" type="password" id="sandi_lama" name="sandi_lama" autocomplete="current-password">
            </div>
            <div class="form-baris">
                <label for="sandi_baru">Kata Sandi Baru</label>
                <input class="isian" type="password" id="sandi_baru" name="sandi_baru" autocomplete="new-password">
                <span class="petunjuk">Minimal 8 karakter.</span>
            </div>
            <div class="form-baris">
                <label for="sandi_ulang">Ulangi Kata Sandi Baru</label>
                <input class="isian" type="password" id="sandi_ulang" name="sandi_ulang" autocomplete="new-password">
            </div>
        </div>
        <button class="tombol tombol-utama" type="submit"><?= ikon('kunci', 17) ?> Simpan Akun</button>
    </form>
</div>

<div class="kartu">
    <div class="kartu-judul"><div><h2>Riwayat Aktivitas Panel</h2><p>20 aktivitas terakhir pada panel admin.</p></div></div>
    <?php
    $log = db()->query('SELECT * FROM log_admin ORDER BY id DESC LIMIT 20')->fetchAll();
    ?>
    <?php if (!$log): ?>
        <p style="color:var(--tinta-3)">Belum ada aktivitas.</p>
    <?php else: ?>
        <div class="tabel-wadah">
            <table class="tabel">
                <thead><tr><th style="width:170px">Waktu</th><th style="width:130px">Aksi</th><th>Keterangan</th></tr></thead>
                <tbody>
                <?php foreach ($log as $l): ?>
                    <tr>
                        <td><?= e(date('d/m/Y H:i', strtotime((string)$l['waktu']) ?: time())) ?></td>
                        <td><?= e($l['aksi']) ?></td>
                        <td><?= e($l['keterangan']) ?><?= $l['nama'] !== '' ? ' <small style="color:var(--tinta-3)">— ' . e($l['nama']) . '</small>' : '' ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php admin_bawah(); ?>
