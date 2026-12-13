/* ==========================================================================
   STM App — interaksi umum + pembaca halaman
   ========================================================================== */
(function () {
    'use strict';

    /* ------------------------------------------------------------- Menu atas */
    var tombolMenu = document.getElementById('tombolMenu');
    var navPublik = document.getElementById('navPublik');
    if (tombolMenu && navPublik) {
        tombolMenu.addEventListener('click', function () {
            var buka = navPublik.classList.toggle('buka');
            tombolMenu.setAttribute('aria-expanded', buka ? 'true' : 'false');
        });
        navPublik.addEventListener('click', function (ev) {
            if (ev.target.tagName === 'A') {
                navPublik.classList.remove('buka');
                tombolMenu.setAttribute('aria-expanded', 'false');
            }
        });
    }


    /* ------------------------------------------------ Menu sisi (halaman depan) */
    var tombolSisi = document.getElementById('tombolSisi');
    var sisiApp = document.getElementById('sisiApp');
    var tiraiSisi = document.getElementById('tiraiSisi');
    if (tombolSisi && sisiApp) {
        var tutupSisi = function () {
            sisiApp.classList.remove('terbuka');
            tombolSisi.setAttribute('aria-expanded', 'false');
            if (tiraiSisi) { tiraiSisi.hidden = true; }
            document.body.style.overflow = '';
        };
        var bukaSisi = function () {
            sisiApp.classList.add('terbuka');
            tombolSisi.setAttribute('aria-expanded', 'true');
            if (tiraiSisi) { tiraiSisi.hidden = false; }
            document.body.style.overflow = 'hidden';
        };
        tombolSisi.addEventListener('click', function () {
            if (sisiApp.classList.contains('terbuka')) { tutupSisi(); } else { bukaSisi(); }
        });
        if (tiraiSisi) { tiraiSisi.addEventListener('click', tutupSisi); }
        sisiApp.addEventListener('click', function (ev) {
            if (ev.target.closest('a') && window.matchMedia('(max-width: 980px)').matches) { tutupSisi(); }
        });
        document.addEventListener('keydown', function (ev) {
            if (ev.key === 'Escape' && sisiApp.classList.contains('terbuka')) { tutupSisi(); }
        });
        window.addEventListener('resize', function () {
            if (window.innerWidth > 980) { tutupSisi(); }
        });
    }

    /* -------------------------------------------------- Konfirmasi formulir */
    /* <form> didengar lewat 'submit' (BUKAN 'click') supaya dialog tidak
       muncul saat pengguna menyentuh isian di dalam formulir. */
    document.addEventListener('submit', function (ev) {
        var form = ev.target;
        if (!form || form.tagName !== 'FORM') { return; }
        var pesan = form.getAttribute('data-confirm');
        if (pesan && !window.confirm(pesan)) {
            ev.preventDefault();
            ev.stopPropagation();
        }
    }, true);

    /* --------------------------------------------------- Pembaca halaman PDF */
    var wadahData = document.getElementById('dataPembaca');
    if (wadahData) {
        initPembaca(wadahData);
    }

    /* ------------------------------------------------- Pembaca teks per ayat */
    var wadahTeks = document.getElementById('teksPembaca');
    if (wadahTeks) {
        initTeksBacaan(wadahTeks);
    }

    /**
     * Surat Yaasin (bacaan teks per ayat): atur ukuran huruf Arab serta
     * tampil/tidaknya tulisan latin & terjemahan. Pilihan diingat peramban.
     */
    function initTeksBacaan(wadah) {
        var kunci = 'stm:teks';
        var keadaan = { arab: 3, latin: 1, arti: 1 };
        try {
            var simpan = JSON.parse(localStorage.getItem(kunci) || 'null');
            if (simpan && typeof simpan === 'object') {
                keadaan.arab = Math.min(5, Math.max(1, Number(simpan.arab) || 3));
                keadaan.latin = simpan.latin === 0 ? 0 : 1;
                keadaan.arti = simpan.arti === 0 ? 0 : 1;
            }
        } catch (e) { /* diabaikan */ }

        var teksKeadaan = ['', 'Kecil', 'Agak kecil', 'Normal', 'Besar', 'Sangat besar'];
        var tombolKecil = document.getElementById('arabKecil');
        var tombolBesar = document.getElementById('arabBesar');
        var label = document.getElementById('ukuranArab');
        var tombolLatin = document.getElementById('tampilLatin');
        var tombolArti = document.getElementById('tampilArti');
        var bar = document.getElementById('barBacaIsi');

        function simpanKeadaan() {
            try { localStorage.setItem(kunci, JSON.stringify(keadaan)); } catch (e) { /* diabaikan */ }
        }

        function gambar() {
            wadah.setAttribute('data-arab', String(keadaan.arab));
            wadah.classList.toggle('tanpa-latin', keadaan.latin === 0);
            wadah.classList.toggle('tanpa-arti', keadaan.arti === 0);
            if (label) { label.textContent = teksKeadaan[keadaan.arab] || 'Normal'; }
            if (tombolLatin) { tombolLatin.setAttribute('aria-pressed', keadaan.latin ? 'true' : 'false'); }
            if (tombolArti) { tombolArti.setAttribute('aria-pressed', keadaan.arti ? 'true' : 'false'); }
            if (tombolLatin) { tombolLatin.classList.toggle('aktif', !!keadaan.latin); }
            if (tombolArti) { tombolArti.classList.toggle('aktif', !!keadaan.arti); }
            if (tombolKecil) { tombolKecil.disabled = keadaan.arab <= 1; }
            if (tombolBesar) { tombolBesar.disabled = keadaan.arab >= 5; }
        }

        if (tombolKecil) {
            tombolKecil.addEventListener('click', function () {
                keadaan.arab = Math.max(1, keadaan.arab - 1);
                gambar(); simpanKeadaan();
            });
        }
        if (tombolBesar) {
            tombolBesar.addEventListener('click', function () {
                keadaan.arab = Math.min(5, keadaan.arab + 1);
                gambar(); simpanKeadaan();
            });
        }
        if (tombolLatin) {
            tombolLatin.addEventListener('click', function () {
                keadaan.latin = keadaan.latin ? 0 : 1;
                gambar(); simpanKeadaan();
            });
        }
        if (tombolArti) {
            tombolArti.addEventListener('click', function () {
                keadaan.arti = keadaan.arti ? 0 : 1;
                gambar(); simpanKeadaan();
            });
        }

        var keAtas = document.getElementById('teksKeAtas');
        if (keAtas) {
            keAtas.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        var menghitung = false;
        function perbaruiKemajuan() {
            menghitung = false;
            if (!bar) { return; }
            var tinggi = document.documentElement.scrollHeight - window.innerHeight;
            var posisi = tinggi > 0 ? (window.scrollY / tinggi) * 100 : 0;
            bar.style.width = Math.min(100, Math.max(0, posisi)) + '%';
        }
        if (bar) {
            window.addEventListener('scroll', function () {
                if (menghitung) { return; }
                menghitung = true;
                window.requestAnimationFrame(perbaruiKemajuan);
            }, { passive: true });
            perbaruiKemajuan();
        }

        gambar();
    }

    function initPembaca(wadah) {
        var data;
        try {
            data = JSON.parse(wadah.textContent);
        } catch (e) {
            return;
        }
        var daftar = (data.halaman || []).map(function (h) {
            return { n: Number(h.n), url: h.url };
        });
        if (!daftar.length) { return; }

        var panggung = document.getElementById('panggung');
        var kunci = 'stm:pos:' + data.slug;
        var mode = 'halaman';
        var langkahZoom = [1, 1.25, 1.5, 1.75, 2, 2.5, 3];
        var zoomIndex = 0;
        var nomor = 1;

        var elAngka = document.getElementById('angkaHalaman');
        var elTotal = document.getElementById('totalHalaman');
        var elGeser = document.getElementById('geserHalaman');
        var elIsian = document.getElementById('isianHalaman');
        var elMundur = document.getElementById('tombolMundur');
        var elMaju = document.getElementById('tombolMaju');
        var elZoomTeks = document.getElementById('zoomTeks');
        var elBar = document.getElementById('barKemajuan');
        var elBarIsi = document.getElementById('barKemajuanIsi');

        if (elTotal) { elTotal.textContent = String(daftar.length); }
        if (elGeser) {
            elGeser.min = '1';
            elGeser.max = String(daftar.length);
        }

        function simpan() {
            try { localStorage.setItem(kunci, String(nomor)); } catch (e) { /* diabaikan */ }
        }

        function bacaSimpan() {
            try {
                var v = parseInt(localStorage.getItem(kunci) || '0', 10);
                return isFinite(v) ? v : 0;
            } catch (e) { return 0; }
        }

        function urlHalaman(n) {
            for (var i = 0; i < daftar.length; i++) {
                if (daftar[i].n === n) { return daftar[i].url; }
            }
            return '';
        }

        function perbaruiAlat() {
            if (elAngka) { elAngka.textContent = String(nomor); }
            if (elGeser) { elGeser.value = String(nomor); }
            if (elIsian && document.activeElement !== elIsian) { elIsian.value = String(nomor); }
            if (elMundur) { elMundur.disabled = nomor <= 1; }
            if (elMaju) { elMaju.disabled = nomor >= daftar.length; }
            if (elBarIsi) { elBarIsi.style.width = ((nomor / daftar.length) * 100).toFixed(2) + '%'; }
        }

        function kertasUntuk(n, malas) {
            var kotak = document.createElement('div');
            kotak.className = 'halaman-kertas';
            kotak.setAttribute('data-halaman', String(n));
            var img = document.createElement('img');
            img.src = urlHalaman(n);
            img.alt = (data.judul || '') + ' — halaman ' + n;
            img.decoding = 'async';
            if (malas) { img.loading = 'lazy'; }
            img.addEventListener('load', function () { putar = null; });
            kotak.appendChild(img);
            var label = document.createElement('span');
            label.className = 'halaman-nomor';
            label.textContent = 'Halaman ' + n;
            kotak.appendChild(label);
            return kotak;
        }

        var putar = null;
        function tampilkanMemuat() {
            panggung.innerHTML = '<div class="pembaca-memuat"><span class="denyut"></span><span>Menyiapkan halaman…</span></div>';
        }

        function gambarSatu(n) {
            tampilkanMemuat();
            var img = new Image();
            img.onload = function () {
                panggung.innerHTML = '';
                panggung.appendChild(kertasUntuk(n, false));
                panggung.scrollTop = 0;
                praload(n + 1);
                praload(n - 1);
            };
            img.onerror = function () {
                panggung.innerHTML = '<div class="pembaca-memuat"><span>Halaman ' + n + ' gagal dimuat.</span>'
                    + '<button type="button" class="alat-tombol" id="cobaLagi">Coba lagi</button></div>';
                var c = document.getElementById('cobaLagi');
                if (c) { c.addEventListener('click', function () { gambarSatu(n); }); }
            };
            img.src = urlHalaman(n);
        }

        var praloadCache = {};
        function praload(n) {
            if (n < 1 || n > daftar.length || praloadCache[n]) { return; }
            praloadCache[n] = true;
            var i = new Image();
            i.src = urlHalaman(n);
        }

        var pengamat = null;
        function gambarSemua() {
            panggung.innerHTML = '';
            var frag = document.createDocumentFragment();
            daftar.forEach(function (h) {
                var kotak = kertasUntuk(h.n, true);
                frag.appendChild(kotak);
            });
            panggung.appendChild(frag);
            if ('IntersectionObserver' in window) {
                if (pengamat) { pengamat.disconnect(); }
                pengamat = new IntersectionObserver(function (entries) {
                    entries.forEach(function (en) {
                        if (en.isIntersecting) {
                            var n = parseInt(en.target.getAttribute('data-halaman'), 10);
                            if (n && n !== nomor) {
                                nomor = n;
                                perbaruiAlat();
                            }
                        }
                    });
                }, { root: panggung, threshold: 0.35 });
                Array.prototype.forEach.call(panggung.querySelectorAll('.halaman-kertas'), function (k) {
                    pengamat.observe(k);
                });
            }
        }

        function tuju(n, gulirHalus) {
            n = Math.max(1, Math.min(daftar.length, n));
            var berubah = n !== nomor || !panggung.querySelector('.halaman-kertas');
            nomor = n;
            perbaruiAlat();
            simpan();
            if (mode === 'halaman') {
                if (berubah) { gambarSatu(n); }
            } else {
                var sasaran = panggung.querySelector('.halaman-kertas[data-halaman="' + n + '"]');
                if (sasaran) {
                    sasaran.scrollIntoView({ block: 'start', behavior: gulirHalus === false ? 'auto' : 'smooth' });
                }
            }
        }

        function aturZoom(arah) {
            zoomIndex = Math.max(0, Math.min(langkahZoom.length - 1, zoomIndex + arah));
            var z = langkahZoom[zoomIndex];
            panggung.style.setProperty('--z', String(z));
            panggung.classList.toggle('kena-zoom', z > 1);
            if (elZoomTeks) { elZoomTeks.textContent = Math.round(z * 100) + '%'; }
        }

        /* Navigasi */
        if (elMundur) { elMundur.addEventListener('click', function () { tuju(nomor - 1); }); }
        if (elMaju) { elMaju.addEventListener('click', function () { tuju(nomor + 1); }); }
        if (elGeser) {
            elGeser.addEventListener('input', function () { tuju(parseInt(elGeser.value, 10) || 1, false); });
        }
        if (elIsian) {
            elIsian.addEventListener('change', function () {
                var v = parseInt(elIsian.value, 10);
                if (isFinite(v)) { tuju(v); } else { perbaruiAlat(); }
            });
            elIsian.addEventListener('keydown', function (ev) {
                if (ev.key === 'Enter') { ev.preventDefault(); elIsian.blur(); }
            });
        }

        /* Zoom & layar penuh */
        var zIn = document.getElementById('zoomMasuk');
        var zOut = document.getElementById('zoomKeluar');
        if (zIn) { zIn.addEventListener('click', function () { aturZoom(1); }); }
        if (zOut) { zOut.addEventListener('click', function () { aturZoom(-1); }); }

        var tombolLayar = document.getElementById('tombolLayar');
        if (tombolLayar) {
            tombolLayar.addEventListener('click', function () {
                if (!document.fullscreenElement) {
                    var el = document.documentElement;
                    if (el.requestFullscreen) { el.requestFullscreen(); }
                } else if (document.exitFullscreen) {
                    document.exitFullscreen();
                }
            });
            document.addEventListener('fullscreenchange', function () {
                tombolLayar.classList.toggle('aktif', !!document.fullscreenElement);
            });
        }

        /* Mode halaman / gulir */
        var modeTombol = Array.prototype.slice.call(document.querySelectorAll('[data-mode]'));
        modeTombol.forEach(function (b) {
            b.addEventListener('click', function () {
                var m = b.getAttribute('data-mode');
                if (m === mode) { return; }
                mode = m;
                modeTombol.forEach(function (x) { x.classList.toggle('aktif', x === b); });
                panggung.classList.toggle('gulir', mode === 'gulir');
                if (mode === 'gulir') { gambarSemua(); tuju(nomor, false); } else { gambarSatu(nomor); }
            });
        });

        /* Papan ketik */
        document.addEventListener('keydown', function (ev) {
            var t = ev.target;
            if (t && (t.tagName === 'INPUT' || t.tagName === 'TEXTAREA' || t.tagName === 'SELECT')) { return; }
            if (ev.key === 'ArrowRight' || ev.key === 'PageDown') { tuju(nomor + 1); ev.preventDefault(); }
            else if (ev.key === 'ArrowLeft' || ev.key === 'PageUp') { tuju(nomor - 1); ev.preventDefault(); }
            else if (ev.key === '+' || ev.key === '=') { aturZoom(1); ev.preventDefault(); }
            else if (ev.key === '-') { aturZoom(-1); ev.preventDefault(); }
        });

        /* Geser (swipe) pada layar sentuh saat belum diperbesar */
        var mulaiX = 0, mulaiY = 0, mulaiWaktu = 0;
        panggung.addEventListener('touchstart', function (ev) {
            if (ev.touches.length !== 1) { return; }
            mulaiX = ev.touches[0].clientX;
            mulaiY = ev.touches[0].clientY;
            mulaiWaktu = Date.now();
        }, { passive: true });
        panggung.addEventListener('touchend', function (ev) {
            if (ev.changedTouches.length !== 1 || zoomIndex > 0) { return; }
            var dx = ev.changedTouches[0].clientX - mulaiX;
            var dy = ev.changedTouches[0].clientY - mulaiY;
            if (Date.now() - mulaiWaktu > 700) { return; }
            if (Math.abs(dx) > 55 && Math.abs(dx) > Math.abs(dy) * 1.4) {
                tuju(nomor + (dx < 0 ? 1 : -1));
            }
        }, { passive: true });

        /* Mulai */
        var awal = bacaSimpan();
        if (awal >= 1 && awal <= daftar.length && awal > 1) {
            nomor = awal;
            perbaruiAlat();
            beriTahu('Dilanjutkan dari halaman ' + awal);
        }
        if (elBar) { elBar.hidden = false; }
        gambarSatu(nomor);
        perbaruiAlat();
    }

    function beriTahu(teks) {
        var kotak = document.createElement('div');
        kotak.textContent = teks;
        kotak.style.cssText = 'position:fixed;left:50%;bottom:96px;transform:translateX(-50%);z-index:99;'
            + 'padding:9px 18px;border-radius:999px;font-size:.82rem;font-weight:600;'
            + 'background:rgba(205,169,74,.95);color:#231C04;box-shadow:0 14px 30px -16px rgba(0,0,0,.8);'
            + 'opacity:0;transition:opacity .25s ease;';
        document.body.appendChild(kotak);
        requestAnimationFrame(function () { kotak.style.opacity = '1'; });
        setTimeout(function () {
            kotak.style.opacity = '0';
            setTimeout(function () { kotak.remove(); }, 300);
        }, 2600);
    }

    /* ------------------------------------- Proses halaman PDF (panel admin) */
    var tombolProses = document.getElementById('tombolProses');
    if (tombolProses) {
        tombolProses.addEventListener('click', function () {
            var id = tombolProses.getAttribute('data-id');
            var total = parseInt(tombolProses.getAttribute('data-total') || '0', 10);
            var csrf = tombolProses.getAttribute('data-csrf');
            var mulai = parseInt(tombolProses.getAttribute('data-mulai') || '1', 10);
            var bar = document.getElementById('kemajuanIsi');
            var teks = document.getElementById('kemajuanTeks');
            var catatan = document.getElementById('kemajuanCatatan');
            var alamat = tombolProses.getAttribute('data-alamat') || 'admin_proses.php';

            if (!total) { return; }
            tombolProses.disabled = true;
            var nomor = Math.max(1, mulai);

            function langkah() {
                var badan = new URLSearchParams();
                badan.set('id', id);
                badan.set('nomor', String(nomor));
                badan.set('csrf', csrf);
                fetch(alamat, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8' },
                    body: badan.toString()
                }).then(function (r) { return r.json(); }).then(function (d) {
                    if (!d || !d.ok) {
                        throw new Error((d && d.pesan) ? d.pesan : 'Gagal memproses halaman.');
                    }
                    nomor = d.lanjut;
                    if (bar) { bar.style.width = Math.min(100, (d.siap / total) * 100) + '%'; }
                    if (teks) { teks.textContent = d.siap + ' / ' + total + ' halaman siap'; }
                    if (catatan && d.pesan) { catatan.textContent = d.pesan; }
                    if (d.selesai) {
                        if (catatan) { catatan.textContent = 'Semua halaman selesai diproses.'; }
                        setTimeout(function () { window.location.href = d.kembali || 'admin.php'; }, 700);
                        return;
                    }
                    langkah();
                }).catch(function (err) {
                    tombolProses.disabled = false;
                    if (catatan) { catatan.textContent = err.message + ' Klik “Lanjutkan” untuk meneruskan.'; }
                    tombolProses.textContent = 'Lanjutkan Proses';
                });
            }
            langkah();
        });
        if (tombolProses.getAttribute('data-auto') === '1') {
            setTimeout(function () { tombolProses.click(); }, 350);
        }
    }

    /* ------------------------------------------ Salin teks (mis. tautan/alamat) */
    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('[data-salin]');
        if (!b) { return; }
        var teks = b.getAttribute('data-salin');
        if (!teks) { return; }
        ev.preventDefault();
        var selesai = function () { beriTahu('Disalin'); };
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(teks).then(selesai, function () {});
        } else {
            var t = document.createElement('textarea');
            t.value = teks;
            document.body.appendChild(t);
            t.select();
            try { document.execCommand('copy'); selesai(); } catch (e) { /* diabaikan */ }
            t.remove();
        }
    });
})();
