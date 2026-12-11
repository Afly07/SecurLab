document.addEventListener('DOMContentLoaded', () => {
    // 1. Toggle navigasi mobile
    document.querySelectorAll('[data-toggle-menu]').forEach((tombol) => {
        tombol.addEventListener('click', () => {
            const targetId = tombol.getAttribute('data-toggle-menu');
            const target = document.getElementById(targetId);
            if (target) {
                target.classList.toggle('hidden');
            }
        });
    });

    // 2. Anti Double-Submit global (data-submit-lock)
    document.querySelectorAll('form[data-submit-lock]').forEach((form) => {
        form.addEventListener('submit', () => {
            if (form.dataset.submitting === 'true') {
                return false;
            }
            form.dataset.submitting = 'true';
            const tombolSubmit = form.querySelector('button[type="submit"]');
            if (tombolSubmit) {
                tombolSubmit.disabled = true;
                tombolSubmit.classList.add('opacity-70', 'cursor-not-allowed');
                tombolSubmit.dataset.originalText = tombolSubmit.textContent;
                tombolSubmit.textContent = 'MEMPROSES...';
            }
        });
    });

    // 3. Pengukur durasi pengerjaan skenario simulasi
    const inputDurasi = document.getElementById('input-durasi-detik');
    const formSimulasi = document.getElementById('form-simulasi-2d');
    if (inputDurasi && formSimulasi) {
        const waktuMulai = Date.now();
        formSimulasi.addEventListener('submit', () => {
            const selisihDetik = Math.max(1, Math.round((Date.now() - waktuMulai) / 1000));
            inputDurasi.value = String(Math.min(selisihDetik, 65535));
        });
    }

    // 4. Interactive URL & Sender Inspector + PINDAI INDIKATOR (Arena Simulasi 2D)
    const bedahTargetUrl = (rawText, senderText) => {
        const teks = (rawText || '').trim();
        if (/^https?:\/\//i.test(teks)) {
            try {
                const parsed = new URL(teks);
                const hostParts = parsed.hostname.split('.');
                let domainUtama = parsed.hostname;
                let subdomainUmpan = '— (Tanpa Subdomain)';

                if (parsed.hostname.endsWith('.ac.id') && hostParts.length >= 3) {
                    domainUtama = hostParts.slice(-3).join('.');
                    subdomainUmpan = hostParts.slice(0, -3).join('.') || '—';
                } else if (hostParts.length > 2) {
                    domainUtama = hostParts.slice(-2).join('.');
                    subdomainUmpan = hostParts.slice(0, -2).join('.');
                }

                return {
                    proto: parsed.protocol.replace(':', '').toUpperCase() + ' (Hanya Enkripsi Jalur)',
                    sub: subdomainUmpan,
                    domain: domainUtama,
                    ext: parsed.pathname && parsed.pathname !== '/' ? parsed.pathname : '/',
                };
            } catch {
                // Fallback
            }
        }

        const cocokApk = teks.match(/\.([a-z0-9]{2,5})(\s|\(|$)/i);
        const ekstensi = cocokApk ? `.${cocokApk[1].toUpperCase()} (Berkas Eksekusi)` : (teks || 'Lampiran');

        return {
            proto: 'Pesan Instan / Lampiran',
            sub: senderText || 'Nomor Pribadi Tidak Dikenal',
            domain: 'Di Luar Domain *.radenfatah.ac.id',
            ext: ekstensi,
        };
    };

    document.querySelectorAll('[data-sandbox-root]').forEach((akar) => {
        const panel = akar.querySelector('[data-inspector-panel]');
        const elProto = akar.querySelector('[data-ins-proto]');
        const elSub = akar.querySelector('[data-ins-sub]');
        const elDomain = akar.querySelector('[data-ins-domain]');
        const elExt = akar.querySelector('[data-ins-ext]');

        akar.querySelectorAll('[data-url-inspector]').forEach((pemicu) => {
            pemicu.addEventListener('click', () => {
                if (!panel) return;
                const hasil = bedahTargetUrl(
                    pemicu.getAttribute('data-inspect-raw'),
                    pemicu.getAttribute('data-inspect-sender')
                );
                if (elProto) elProto.textContent = hasil.proto;
                if (elSub) elSub.textContent = hasil.sub;
                if (elDomain) elDomain.textContent = hasil.domain;
                if (elExt) elExt.textContent = hasil.ext;
                panel.classList.remove('hidden');
            });
        });

        akar.querySelector('[data-inspector-close]')?.addEventListener('click', () => {
            panel?.classList.add('hidden');
        });

        const tombolPindai = akar.querySelector('[data-scan-trigger]');
        if (tombolPindai) {
            let aktif = false;
            tombolPindai.addEventListener('click', () => {
                aktif = !aktif;
                akar.querySelectorAll('[data-scan-spot]').forEach((spot) => {
                    spot.classList.toggle('ring-2', aktif);
                    spot.classList.toggle('ring-[#00F0FF]', aktif);
                    spot.classList.toggle('border-dashed', aktif);
                    spot.classList.toggle('border-[#00F0FF]', aktif);
                });
                if (panel && aktif) {
                    const pemicuPertama = akar.querySelector('[data-url-inspector]');
                    if (pemicuPertama) pemicuPertama.click();
                }
                tombolPindai.textContent = aktif ? '⌖ SEMBUNYIKAN SOROTAN' : '⌖ PINDAI INDIKATOR';
            });
        }
    });

    // 5. Real-Time Crack-Time & Pattern Analyzer (uji_sandi)
    const inputUjiSandi = document.getElementById('sandbox-uji-sandi');
    const barUjiSandi = document.getElementById('sandbox-bar-sandi');
    const labelUjiSandi = document.getElementById('sandbox-label-sandi');
    const crackTimeEl = document.getElementById('sandbox-crack-time');
    const warningPolaEl = document.getElementById('sandbox-pattern-warning');

    const evaluasiSandi = (nilai) => {
        if (!barUjiSandi || !labelUjiSandi) return;

        const peringatan = [];
        if (/\d{9,12}/.test(nilai)) {
            peringatan.push('Terdeteksi pola NIM 9–12 digit angka (informasi publik kampus, mudah ditebak).');
        }
        if (/(199\d|200\d|201\d|202\d)/.test(nilai)) {
            peringatan.push('Terdeteksi pola tahun lahir / angkatan (199x–202x) yang rentan kamus tebakan.');
        }
        if (/(12345|123456|qwerty|password|sandi|admin|simak|radenfatah)/i.test(nilai)) {
            peringatan.push('Terdeteksi urutan karakter umum / kata kunci populer yang ada di daftar wordlist peretas.');
        }

        let skor = 0;
        if (nilai.length >= 8) skor += 20;
        if (nilai.length >= 12) skor += 30;
        if (nilai.length >= 16) skor += 10;
        if (/[A-Z]/.test(nilai) && /[a-z]/.test(nilai)) skor += 15;
        if (/[0-9]/.test(nilai)) skor += 10;
        if (/[^A-Za-z0-9]/.test(nilai)) skor += 15;
        if (peringatan.length > 0) skor = Math.min(skor, 35);

        barUjiSandi.style.width = `${skor}%`;

        if (nilai.length === 0) {
            labelUjiSandi.textContent = 'Menunggu input simulasi...';
            labelUjiSandi.className = 'mt-1 block font-bold text-[#9CA3B8]';
            barUjiSandi.className = 'h-2 transition-all duration-200 bg-[#9CA3B8]';
            if (crackTimeEl) crackTimeEl.textContent = '—';
        } else if (skor < 45) {
            labelUjiSandi.textContent = 'RENTAN — Mudah Dibobol';
            labelUjiSandi.className = 'mt-1 block font-bold text-[#FF003C]';
            barUjiSandi.className = 'h-2 transition-all duration-200 bg-[#FF003C]';
            if (crackTimeEl) crackTimeEl.textContent = 'Instan (< 2 Detik)';
        } else if (skor < 80) {
            labelUjiSandi.textContent = 'SEDANG — Tingkatkan ke Passphrase >= 12 Karakter';
            labelUjiSandi.className = 'mt-1 block font-bold text-[#FCEE0A]';
            barUjiSandi.className = 'h-2 transition-all duration-200 bg-[#FCEE0A]';
            if (crackTimeEl) crackTimeEl.textContent = skor < 60 ? '3 Jam' : '42 Tahun';
        } else {
            labelUjiSandi.textContent = 'TANGGUH — Standar Passphrase Akademik';
            labelUjiSandi.className = 'mt-1 block font-bold text-[#00E599]';
            barUjiSandi.className = 'h-2 transition-all duration-200 bg-[#00E599]';
            if (crackTimeEl) crackTimeEl.textContent = 'Berabad-abad (> 10^12 Tahun)';
        }

        if (warningPolaEl) {
            if (peringatan.length > 0) {
                warningPolaEl.innerHTML = peringatan.map((p) => `<div>⚠ ${p}</div>`).join('');
                warningPolaEl.classList.remove('hidden');
            } else {
                warningPolaEl.classList.add('hidden');
                warningPolaEl.innerHTML = '';
            }
        }
    };

    if (inputUjiSandi) {
        inputUjiSandi.addEventListener('input', () => evaluasiSandi(inputUjiSandi.value || ''));
    }

    document.querySelectorAll('[data-fill-passphrase]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!inputUjiSandi) return;
            const contoh = btn.getAttribute('data-fill-passphrase') || 'SungaiMusi!74#KampusAman';
            inputUjiSandi.value = contoh;
            evaluasiSandi(contoh);
        });
    });

    // 6. Interactive Privacy Exposure Simulator (privasi_akun)
    document.querySelectorAll('[data-privacy-sim]').forEach((wadah) => {
        const toggles = wadah.querySelectorAll('[data-privacy-toggle]');
        const elScore = wadah.querySelector('[data-exposure-score]');
        const elBadge = wadah.querySelector('[data-exposure-badge]');
        const elBar = wadah.querySelector('[data-exposure-bar]');
        const elDesc = wadah.querySelector('[data-exposure-desc]');

        const hitungEksposur = () => {
            let skor = 0;
            toggles.forEach((t) => {
                if (t.checked) {
                    skor += parseInt(t.getAttribute('data-risk-weight') || '30', 10);
                }
            });
            skor = Math.min(100, skor);

            if (elScore) elScore.textContent = `${skor}%`;
            if (elBar) elBar.style.width = `${Math.max(5, skor)}%`;

            if (skor === 0) {
                if (elScore) elScore.className = 'font-mono text-3xl font-bold tabular-nums text-[#00E599]';
                if (elBar) elBar.className = 'h-2 bg-[#00E599] transition-all duration-200';
                if (elBadge) {
                    elBadge.textContent = 'TERLINDUNGI (LEAST PRIVILEGE)';
                    elBadge.className = 'rounded-sm border border-[#00E599]/50 bg-[#00E599]/10 px-2 py-0.5 font-mono text-[10px] font-bold text-[#00E599]';
                }
                if (elDesc) elDesc.textContent = 'Seluruh izin sensitif & kebocoran PII telah dibatasi ke tingkat minimum yang aman.';
            } else if (skor <= 50) {
                if (elScore) elScore.className = 'font-mono text-3xl font-bold tabular-nums text-[#FCEE0A]';
                if (elBar) elBar.className = 'h-2 bg-[#FCEE0A] transition-all duration-200';
                if (elBadge) {
                    elBadge.textContent = 'RISIKO MENENGAH';
                    elBadge.className = 'rounded-sm border border-[#FCEE0A]/50 bg-[#FCEE0A]/10 px-2 py-0.5 font-mono text-[10px] font-bold text-[#FCEE0A]';
                }
                if (elDesc) elDesc.textContent = 'Masih terdapat atribut lokasi atau daftar kontak yang dapat dipanen pihak ketiga.';
            } else {
                if (elScore) elScore.className = 'font-mono text-3xl font-bold tabular-nums text-[#FF003C]';
                if (elBar) elBar.className = 'h-2 bg-[#FF003C] transition-all duration-200';
                if (elBadge) {
                    elBadge.textContent = 'EKSPLOITASI TINGGI';
                    elBadge.className = 'rounded-sm border border-[#FF003C]/50 bg-[#FF003C]/10 px-2 py-0.5 font-mono text-[10px] font-bold text-[#FF003C]';
                }
                if (elDesc) elDesc.textContent = 'Kombinasi PII/SMS/Lokasi terbuka memicu risiko pencurian identitas, doxing, & penyadapan OTP.';
            }
        };

        toggles.forEach((t) => t.addEventListener('change', hitungEksposur));
        hitungEksposur();
    });

    // 7. Tambah / hapus baris opsi dinamis (3 - 4 opsi) pada form Admin Skenario Simulasi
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
