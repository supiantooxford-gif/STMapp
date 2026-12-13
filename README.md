# STM App — Sirojuth Tholibiin Mootilango Application

Aplikasi kumpulan bacaan (Yaasin, Tahlil, Doa, Istighosah, Maulid, Ratib, dan lainnya).
**Surat Yaasin** tersedia langsung sebagai bacaan teks per ayat (Arab + latin + terjemahan),
kategori **Surat Pilihan** berisi **tujuh surah** (Al-Mulk, Al-Waqi'ah, Al-Kahfi, As-Sajdah,
Al-Insan, Ar-Rahman, Luqman), bagian **Al-Qur'an** berisi **114 surah lengkap** (6236 ayat)
dengan arti, dan kategori **Doa** berisi **12 kelompok / 105 doa** (Arab + latin + terjemahan +
sumber tiap doa).
**Pembaca terbuka untuk umum tanpa login**; hanya **Super Admin** yang masuk untuk mengisi bacaan.

## Alur utama

1. Super Admin masuk di `masuk.php` (akun bawaan `admin` / `admin123`, **ganti segera** di menu *Akun Saya*).
   Halaman publik **tidak** mencetak tombol Login (permintaan pemilik); tautan *Panel* hanya muncul bila sudah masuk.
2. Menu **Tambah Bacaan** → isi judul, kategori, keterangan, unggah berkas **PDF**.
3. Aplikasi mengubah setiap halaman PDF menjadi **gambar halaman** (JPEG) memakai `pdftoppm` (poppler-utils).
   Proses dijalankan bertahap di peramban admin (3 halaman per permintaan) sehingga tahan koneksi lambat
   dan dapat dilanjutkan bila terputus.
4. Gambar halaman diunggah ke **proxy media platform** (server-side, `inc/helpers.php → media_upload()`);
   bila token/proxy tidak tersedia, berkas disimpan pada folder `berkas/` sebagai cadangan dan URL relatif
   yang dipakai. **Tidak ada token media yang pernah dicetak ke HTML.**
5. Pembaca membuka `bacaan.php?b=<slug>`: tampilan halaman gambar dengan zoom (100–300 %), mode
   gulir semua halaman, layar penuh, geser halaman, panah papan ketik, geser (swipe) di ponsel, dan
   posisi terakhir dibaca diingat di peramban.

## Bacaan teks per ayat (Surat Yaasin)

Selain gambar halaman PDF, sebuah bacaan boleh berisi **teks per ayat** (tabel `ayat`). Surat Yaasin
sudah disiapkan otomatis oleh migrasi skema **v7**: 83 ayat, masing-masing **teks Arab berharakat,
tulisan latin, dan terjemahan** (`inc/data_yaasin.php`). Pembacanya `bacaan.php?b=surat-yaasin`
(ditangani `inc/bacaan_teks.php`) dengan pengatur **ukuran huruf Arab (A−/A+)**, tombol **Latin** &
**Arti**, pintasan lompat ke ayat, bilah kemajuan baca, dan gaya cetak. Huruf **Amiri** (SIL OFL 1.1)
disimpan di `assets/fonts/` sehingga tidak bergantung layanan luar.

## Surat Pilihan (Arab + latin + arti)

Kategori **Surat Pilihan** berisi **tujuh surah**: Al-Mulk, Al-Waqi'ah, Al-Kahfi, As-Sajdah,
Al-Insan, Ar-Rahman, dan Luqman. Tiap surah menjadi satu bacaan (satu kartu) dan dibaca dengan
pembaca yang sama seperti Surat Yaasin (A−/A+, tombol Latin & Arti, lompat ke ayat).

- Aturannya di `inc/surat_pilihan.php` (`surat_pilihan_daftar()`, `surat_pilihan_semai()`,
  `surat_pilihan_info()`), disemai otomatis oleh migrasi skema **v10**.
- **Ayatnya diambil apa adanya** dari `inc/data/quran.json` (sumber equran.id, terjemahan Kemenag) —
  tidak ada salinan kedua dan tidak ada teks yang diketik ulang.

## Ikon Fitur Utama: ikon bawaan atau ikon unggahan

Super Admin memilih **salah satu dari dua pilihan ikon** untuk setiap fitur utama (kategori) pada
**Kategori Bacaan** (`admin_kategori.php`): **ikon bawaan** (8 pilihan, `IKON_KATEGORI`) atau
**unggah ikon sendiri** (PNG/JPG/WEBP/GIF, maks 4 MB, lewat proxy media). Ikon unggahan dipakai
bila ada, di semua tempat: ubin Fitur Utama, bilah sisi, pil kategori, dan panel. Aturannya satu
tempat — `kategori_ikon()` / `kategori_ikon_unggahan()` (`inc/helpers.php`) memakai kolom baru
`kategori.ikon_gambar` (skema v13).

## Fitur tanpa isi & menu bilah sisi

- Fitur (kategori) yang belum ada isinya menampilkan **"Masih dalam tahap pengembangan"**.
- Bilah sisi berisi **Beranda → kategori → Tentang Aplikasi**. Menu **Bantuan** dihapus
  (permintaan pemilik v1.11.0); halaman `cari.php` tetap ada karena dipakai kotak Cari di bilah atas.
- Isi bacaan **Istighotsah dihapus** (v1.11.0) — kategori tetap ada dan menampilkan pesan tahap
  pengembangan sampai pemilik mengunggah lagi.

## Kategori Doa (12 kelompok, 105 doa)

Permintaan pemilik: *"Pada Bagian Do'a isi dengan: Doa Harian, Doa Rezeki, Doa Tolak Bala, Doa
Kesehatan, Doa Perjalanan, Doa Ilmu, Doa Waktu Tertentu, Doa Kualitas Diri, Doa Pernikahan &
Rumah Tangga, Doa Hamil & Persalinan, Doa Para Nabi di Al-Qur'an, Doa Kematian"*.

- 12 **kartu kelompok** di dalam kategori **Doa**; tiap kelompok satu halaman berisi doa-doanya.
- Tiap doa: **Arab + tulisan latin + terjemahan**, dan **sumber dicetak kecil di bawah doanya**
  (mis. `HR. Abu Dawud no. 5096`, `QS. Al-Baqarah: 201`), plus catatan pemakaian bila ada.
- Aturannya di `inc/doa.php` (`doa_kelompok()`, `doa_jumlah()`, `doa_kategori_id()`,
  `doa_semai()`, `doa_perbaiki_keterangan()`); isi doa di **`inc/data_doa.php`** yang dihasilkan
  **`stm_buat_data_doa.php`** (root workspace) — jalankan `php stm_buat_data_doa.php` bila isi diubah.
- 🚨 **Teks ayat Al-Qur'an tidak diketik ulang**: diambil apa adanya (Arab, latin, terjemahan
  Kemenag) dari `inc/data/quran.json` oleh pembuat berkas data. Doa dari hadits disertai nama kitab
  + nomor hadits; lafal yang hanya *masyhur* (bukan hadits marfu') **diberi tanda terus terang**
  pada kolom sumber.
- Penyemaian oleh migrasi skema **v11** (idempoten `INSERT OR IGNORE`) sehingga suntingan atau
  penghapusan oleh pemilik lewat panel **tidak** dihidupkan lagi. Migrasi **v12** merapikan
  keterangan kelompok (dulu `N doa · Arab, latin, dan terjemahan.` sehingga kata "N doa" tercetak
  dua kali pada kartu).

## Bacaan Tahlil

Isi bacaan Tahlil **dihapus pada versi 1.9.0** atas permintaan pemilik ("masih belum sesuai").
Kategori **Tahlil** tetap ada dan bisa diisi lagi lewat panel Super Admin; penyemaian 12 bagian
dari versi 1.8.0 sudah dibuang (`inc/data_tahlil.php` dan `stm_buat_data_tahlil.php` dihapus),
jadi isinya tidak akan muncul sendiri lagi.

## Kalender & hari libur nasional

Menu **Kalender Hijriyah** menampilkan kisi satu **bulan Masehi** berisi tanggal Masehi, tanggal
Hijriah (angka Arab), pasaran Jawa, titik hari besar Islam, dan **hari libur nasional** — angka
tanggal libur dicetak **merah** sedangkan latar selnya tetap putih.

- Aturannya di `inc/libur.php` (Keputusan Presiden No. 8 Tahun 2024 + SKB 3 Menteri):
  tanggal tetap (1 Jan, 1 Mei, 1 Jun, 17 Agu, 25 Des), Paskah/Jumat Agung/Kenaikan dihitung sendiri,
  hari besar Islam dari tabel Kemenag `inc/data/hijriyah.json`.
- Tanggal **Tahun Baru Imlek, Nyepi, dan Waisak** ditetapkan setiap tahun oleh SKB 3 Menteri, jadi
  disimpan terpisah di `inc/data/libur_nasional.json` (sudah terisi 2024–2027). Setelah SKB tahun
  berikutnya terbit, cukup tambahkan blok tahun baru di berkas itu — aplikasi langsung
  menampilkannya. Tahun yang belum terbit SKB-nya diberi catatan pada kartu "Hari Libur Nasional".

## Struktur

| Berkas / folder | Isi |
|---|---|
| `index.php` | Beranda: hero, kategori, daftar bacaan, Tentang Aplikasi (alamat, peta, WhatsApp), pencarian |
| `kategori.php`, `cari.php` | Daftar bacaan per kategori (kategori **Al-Qur'an** menampilkan 114 surah + pencarian) & hasil pencarian |
| `surah.php` | Pembaca satu surah Al-Qur'an (`?n=1..114`): Arab, latin, terjemahan, navigasi surah |
| `bacaan.php` | Pembaca halaman gambar (JSON `#dataPembaca`); bacaan teks → `inc/bacaan_teks.php` |
| `masuk.php`, `keluar.php` | Masuk/keluar Super Admin |
| `admin.php` | Dasbor: statistik, proses tertunda, daftar bacaan (ubah/sembunyikan/hapus) |
| `admin_bacaan.php` | Formulir tambah/ubah bacaan + unggah PDF + pratinjau halaman |
| `admin_proses.php` | Endpoint JSON pemroses halaman (dipanggil berulang oleh `assets/app.js`) |
| `admin_kategori.php` | Kelola kategori (ikon, urutan, aktif) |
| `admin_pengaturan.php` | Nama aplikasi, identitas lembaga, **alamat + tautan peta + nomor WhatsApp + teks butir Tentang Aplikasi (maks 5.000 karakter)** (tampil di Tentang Aplikasi), teks beranda, **logo**, mutu halaman (150/200/250 dpi) |
| `admin_akun.php` | Ganti nama/nama pengguna/kata sandi + riwayat aktivitas panel |
| `inc/` | `config`, `init` (sesi+aset), `db` (skema, migrasi & semai), `helpers` (termasuk `kategori_ikon()`), `pdf` (konversi), `bacaan_teks` (pembaca ayat), `data_yaasin` (83 ayat), `quran` (114 surah/6236 ayat), `data/quran.json` (data Al-Qur'an), `surat_pilihan`, **`doa` + `data_doa` (12 kelompok / 105 doa)**, `layout`, `admin_layout` |
| `assets/style.css`, `assets/app.js` | Tema hijau–emas bernuansa mushaf + interaksi pembaca & panel |
| `assets/fonts/` | Huruf Arab **Amiri** (400/700 woff2) + `OFL.txt` untuk bacaan ayat |
| `data/stm.sqlite` | Basis data (SQLite; `data/.sesi` menyimpan sesi) |
| `berkas/` | Hanya dipakai bila proxy media tidak tersedia (cadangan lokal) |

## Catatan teknis penting

- Skema: `SCHEMA_VERSION` + `schema_wajib()` (daftar tabel & kolom wajib) + penanda `data/.schema_ok`;
  `ensure_schema()` dibungkus satu `BEGIN IMMEDIATE` dengan `WAL` + `busy_timeout`.
- **mbstring & curl tidak diandalkan**: panjang teks memakai `panjang_teks()`, unggahan HTTP memakai
  curl bila ada dan *stream context* bila tidak (`media_kirim_proxy()`).
- Kontrak proxy media: body **mentah** dengan `Content-Type: application/octet-stream` (bukan multipart),
  jenis berkas dikenali dari ekstensi pada `?filename=`. `Content-Type` lain ditolak `415`.
- PDF sumber disimpan sementara di `data/pdf/bacaan-<id>.pdf`, dihapus setelah semua halaman selesai
  (salinan aslinya tersimpan pada `pdf_url`).
- Semua tautan/aset memakai **path relatif** (aplikasi disajikan pada subpath `/<slug>/`).
- Versi aset memakai `?v=<filemtime>` (`aset()` di `inc/init.php`).

## Berkas uji (di root workspace, bukan bagian aplikasi)

- `bash tests_stm_alur.sh` — alur publik + unggah + proses + pembaca (26 pemeriksaan).
- `bash tests_stm_admin.sh` — CRUD panel, ganti sandi, ganti/hapus PDF, pengaturan (23).
- `bash tests_stm_logo_peta.sh` — logo unggahan dipakai di halaman publik, alamat/WA/peta & teks panjang Tentang Aplikasi, tombol lama hilang (31).
- `bash check_stm_ui.sh` — Playwright tampilan & interaksi (31).
- `bash tests_stm_yaasin.sh` — bacaan teks per ayat: migrasi v7, 83 ayat, panel menolak PDF (65).
- `bash check_stm_yaasin_ui.sh` — Playwright pembaca Surat Yaasin 1440/390 px (46).
- `bash tests_stm_quran.sh` — Al-Qur'an: migrasi v8, 114 surah/6236 ayat vs data sumber (67).
- `bash check_stm_quran_ui.sh` — Playwright daftar 114 surah & pembaca surah 1440/390 px (59).
- `bash cek_live_stm.sh` — uji alamat LIVE termasuk unggahan CDN (17; data uji dibersihkan).
- `node check_stm_live_ui.js` — tampilan di alamat LIVE (14).
- `node check_stm_live_e2e.js` — E2E LIVE lewat antarmuka: masuk → unggah → proses otomatis → baca
  (gambar CDN, zoom, mode gulir) → hapus bacaan uji (11; perpustakaan dibersihkan di awal & akhir).
