document.addEventListener('DOMContentLoaded', () => {
    // Toggle navigasi mobile
    document.querySelectorAll('[data-toggle-menu]').forEach((tombol) => {
        tombol.addEventListener('click', () => {
            const targetId = tombol.getAttribute('data-toggle-menu');
            const target = document.getElementById(targetId);
            if (target) {
                target.classList.toggle('hidden');
            }
        });
    });

    // Pengukur durasi pengerjaan skenario simulasi
    const inputDurasi = document.getElementById('input-durasi-detik');
    const formSimulasi = document.getElementById('form-simulasi-2d');
    if (inputDurasi && formSimulasi) {
        const waktuMulai = Date.now();
        formSimulasi.addEventListener('submit', () => {
            const selisihDetik = Math.max(1, Math.round((Date.now() - waktuMulai) / 1000));
            inputDurasi.value = String(Math.min(selisihDetik, 65535));
        });
    }

    // Meteran kekuatan sandi edukatif pada komponen uji_sandi
    const inputUjiSandi = document.getElementById('sandbox-uji-sandi');
    const barUjiSandi = document.getElementById('sandbox-bar-sandi');
    const labelUjiSandi = document.getElementById('sandbox-label-sandi');
    if (inputUjiSandi && barUjiSandi && labelUjiSandi) {
        inputUjiSandi.addEventListener('input', () => {
            const nilai = inputUjiSandi.value || '';
            let skor = 0;
            if (nilai.length >= 8) skor += 25;
            if (nilai.length >= 12) skor += 25;
            if (/[A-Z]/.test(nilai) && /[a-z]/.test(nilai)) skor += 20;
            if (/[0-9]/.test(nilai)) skor += 15;
            if (/[^A-Za-z0-9]/.test(nilai)) skor += 15;

            barUjiSandi.style.width = `${skor}%`;

            if (nilai.length === 0) {
                labelUjiSandi.textContent = 'Ketik contoh kata sandi untuk menguji entropi...';
                barUjiSandi.className = 'h-2 rounded-full transition-all duration-200 bg-slate-700';
            } else if (skor < 50) {
                labelUjiSandi.textContent = 'Lemah — Rentan ditebak (Brute-Force / Dictionary Attack)';
                barUjiSandi.className = 'h-2 rounded-full transition-all duration-200 bg-rose-500';
            } else if (skor < 85) {
                labelUjiSandi.textContent = 'Sedang — Tambahkan panjang >= 12 karakter & simbol unik';
                barUjiSandi.className = 'h-2 rounded-full transition-all duration-200 bg-amber-400';
            } else {
                labelUjiSandi.textContent = 'Kuat — Passphrase tangguh untuk akun akademik';
                barUjiSandi.className = 'h-2 rounded-full transition-all duration-200 bg-emerald-400';
            }
        });
    }

    // Tambah / hapus baris opsi dinamis (3 - 4 opsi) pada form Admin Skenario Simulasi
    const wadahOpsi = document.getElementById('wadah-opsi-dinamis');
    const tombolTambahOpsi = document.getElementById('tombol-tambah-opsi');

    if (wadahOpsi && tombolTambahOpsi) {
        const labelHuruf = ['A', 'B', 'C', 'D'];

        const perbaruiLabelOpsi = () => {
            const daftarBaris = wadahOpsi.querySelectorAll('[data-baris-opsi]');
            daftarBaris.forEach((baris, idx) => {
                const huruf = labelHuruf[idx] || String.fromCharCode(65 + idx);
                const inputLabel = baris.querySelector('[data-input-label]');
                const badgeLabel = baris.querySelector('[data-badge-label]');
                const radioBenar = baris.querySelector('[data-radio-benar]');
                const tombolHapus = baris.querySelector('[data-hapus-opsi]');

                if (inputLabel) inputLabel.value = huruf;
                if (badgeLabel) badgeLabel.textContent = `OPSI ${huruf}`;
                if (radioBenar) radioBenar.value = String(idx);

                baris.querySelectorAll('[data-field]').forEach((el) => {
                    const namaField = el.getAttribute('data-field');
                    el.setAttribute('name', `opsi[${idx}][${namaField}]`);
                });

                if (tombolHapus) {
                    tombolHapus.classList.toggle('hidden', daftarBaris.length <= 3);
                }
            });

            tombolTambahOpsi.classList.toggle('hidden', daftarBaris.length >= 4);
        };

        tombolTambahOpsi.addEventListener('click', () => {
            const daftarBaris = wadahOpsi.querySelectorAll('[data-baris-opsi]');
            if (daftarBaris.length >= 4) return;

            const contoh = daftarBaris[daftarBaris.length - 1].cloneNode(true);
            contoh.querySelectorAll('input[type="text"], textarea').forEach((el) => {
                el.value = '';
            });
            contoh.querySelectorAll('input[type="number"]').forEach((el) => {
                el.value = '0';
            });
            const radio = contoh.querySelector('[data-radio-benar]');
            if (radio) radio.checked = false;

            wadahOpsi.appendChild(contoh);
            perbaruiLabelOpsi();
        });

        wadahOpsi.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-hapus-opsi]');
            if (!btn) return;
            const daftarBaris = wadahOpsi.querySelectorAll('[data-baris-opsi]');
            if (daftarBaris.length <= 3) return;
            const baris = btn.closest('[data-baris-opsi]');
            const radioTerhapus = baris.querySelector('[data-radio-benar]')?.checked;
            baris.remove();
            if (radioTerhapus) {
                const radioPertama = wadahOpsi.querySelector('[data-radio-benar]');
                if (radioPertama) radioPertama.checked = true;
            }
            perbaruiLabelOpsi();
        });

        perbaruiLabelOpsi();
    }
});
