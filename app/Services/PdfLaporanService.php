<?php

namespace App\Services;

class PdfLaporanService
{
    /**
     * Hasilkan dokumen biner PDF-1.4 standar (Landscape A4) terpseudonimisasi sesuai UU PDP No. 27/2022 (R01..Rn).
     *
     * @param  list<array<string, mixed>>  $barisLaporan
     * @param  array<string, mixed>  $ringkasanKolektif
     */
    public function buatDokumenPdf(array $barisLaporan, array $ringkasanKolektif): string
    {
        $perHalaman = 20;
        $potonganHalaman = empty($barisLaporan) ? [[]] : array_chunk($barisLaporan, $perHalaman);
        $totalHalaman = count($potonganHalaman);

        $kontenHalaman = [];

        foreach ($potonganHalaman as $indeksHal => $daftarBaris) {
            $nomorHal = $indeksHal + 1;
            $ops = [];

            // Header gelap tipis
            $ops[] = '0.06 0.09 0.16 rg 36 525 770 46 re f';
            $ops[] = '0.02 0.71 0.83 RG 1 w 36 525 770 46 re S';

            $ops[] = $this->teks(48, 551, 'F2', 12.5, 'LAPORAN REKAPITULASI RISET SECURLAB v3.0 (PSEUDONIMISASI UU PDP NO. 27/2022)', [0.95, 0.97, 0.99]);
            $ops[] = $this->teks(48, 535, 'F1', 8.5, 'Program Studi Sistem Informasi - FST UIN Raden Fatah Palembang | Dicetak: '.now()->format('d/m/Y H:i')." | Hal {$nomorHal}/{$totalHalaman}", [0.65, 0.75, 0.85]);

            $yMulaiTabel = 505;
            if ($nomorHal === 1) {
                $ops[] = '0.95 0.97 0.99 rg 36 482 770 32 re f';
                $ops[] = '0.75 0.82 0.88 RG 0.6 w 36 482 770 32 re S';

                $infoRingkas = sprintf(
                    'Responden: %d  |  Tuntas 5 Tahap: %d  |  Retensi: %d  |  Rata Simulasi: %s  |  Rata Gap: %s  |  Rata SUS: %s',
                    $ringkasanKolektif['total_responden'] ?? 0,
                    $ringkasanKolektif['selesai_semua'] ?? 0,
                    $ringkasanKolektif['selesai_retensi'] ?? 0,
                    $ringkasanKolektif['rata_simulasi'] !== null ? number_format((float) $ringkasanKolektif['rata_simulasi'], 2) : '-',
                    $ringkasanKolektif['rata_gap'] !== null ? number_format((float) $ringkasanKolektif['rata_gap'], 2) : '-',
                    $ringkasanKolektif['rata_sus'] !== null ? number_format((float) $ringkasanKolektif['rata_sus'], 2) : '-'
                );
                $ops[] = $this->teks(48, 495, 'F2', 8.2, $infoRingkas, [0.08, 0.12, 0.20]);
                $yMulaiTabel = 464;
            }

            $kolom = [
                ['x' => 40, 'judul' => 'KODE'],
                ['x' => 76, 'judul' => 'ANGKT'],
                ['x' => 112, 'judul' => 'JK'],
                ['x' => 134, 'judul' => 'PS/MK'],
                ['x' => 176, 'judul' => 'PRE K/A/B'],
                ['x' => 258, 'judul' => 'SIMULASI'],
                ['x' => 312, 'judul' => 'GAP'],
                ['x' => 354, 'judul' => 'POST K/A/B'],
                ['x' => 440, 'judul' => 'RETENSI K/A/B'],
                ['x' => 534, 'judul' => 'SUS'],
                ['x' => 574, 'judul' => 'KELAYAKAN'],
                ['x' => 686, 'judul' => 'STATUS'],
            ];

            $ops[] = '0.12 0.18 0.28 rg 36 '.($yMulaiTabel - 16).' 770 20 re f';
            foreach ($kolom as $kol) {
                $ops[] = $this->teks($kol['x'], $yMulaiTabel - 10, 'F2', 7.3, $kol['judul'], [0.95, 0.98, 1.0]);
            }

            $yBaris = $yMulaiTabel - 32;

            if (empty($daftarBaris)) {
                $ops[] = $this->teks(48, $yBaris, 'F1', 9, 'Belum ada data responden yang sesuai dengan filter laporan.', [0.3, 0.35, 0.4]);
            } else {
                foreach ($daftarBaris as $idx => $item) {
                    if ($idx % 2 === 1) {
                        $ops[] = '0.96 0.98 0.99 rg 36 '.($yBaris - 5).' 770 17 re f';
                    }
                    $ops[] = '0.86 0.90 0.94 RG 0.4 w 36 '.($yBaris - 5).' 770 17 re S';

                    $warnaTeks = [0.10, 0.14, 0.20];
                    $kontrol = (! empty($item['pernah_prasurvei']) ? 'Y' : 'T').'/'.(! empty($item['sudah_mk_keamanan']) ? 'Y' : 'T');
                    $preTri = $item['pre_k'] !== null
                        ? sprintf('%.0f/%.0f/%.0f', $item['pre_k'], $item['pre_a'], $item['pre_b'])
                        : '-';
                    $postTri = $item['post_k'] !== null
                        ? sprintf('%.0f/%.0f/%.0f', $item['post_k'], $item['post_a'], $item['post_b'])
                        : '-';
                    $retTri = $item['retensi_k'] !== null
                        ? sprintf('%.0f/%.0f/%.0f', $item['retensi_k'], $item['retensi_a'], $item['retensi_b'])
                        : '-';

                    $ops[] = $this->teks(40, $yBaris, 'F2', 7.8, (string) $item['kode_responden'], $warnaTeks);
                    $ops[] = $this->teks(76, $yBaris, 'F1', 7.8, (string) ($item['angkatan'] ?? '-'), $warnaTeks);
                    $ops[] = $this->teks(112, $yBaris, 'F1', 7.8, (string) ($item['jenis_kelamin'] ?? '-'), $warnaTeks);
                    $ops[] = $this->teks(134, $yBaris, 'F1', 7.8, $kontrol, $warnaTeks);
                    $ops[] = $this->teks(176, $yBaris, 'F1', 7.8, $preTri, $warnaTeks);
                    $ops[] = $this->teks(258, $yBaris, 'F1', 7.8, $this->angka($item['rata_simulasi']), $warnaTeks);
                    $ops[] = $this->teks(312, $yBaris, 'F1', 7.8, $this->angka($item['knowing_doing_gap']), $warnaTeks);
                    $ops[] = $this->teks(354, $yBaris, 'F1', 7.8, $postTri, $warnaTeks);
                    $ops[] = $this->teks(440, $yBaris, 'F1', 7.8, $retTri, $warnaTeks);
                    $ops[] = $this->teks(534, $yBaris, 'F2', 7.8, $this->angka($item['skor_sus']), $warnaTeks);
                    $ops[] = $this->teks(574, $yBaris, 'F1', 7.8, (string) ($item['kategori_sus'] ?? '-'), $warnaTeks);
                    $ops[] = $this->teks(686, $yBaris, 'F1', 7.8, $item['selesai_semua'] ? 'TUNTAS' : 'PROSES', $warnaTeks);

                    $yBaris -= 18;
                }
            }

            $ops[] = $this->teks(36, 24, 'F1', 7.3, 'Kepatuhan UU PDP No. 27/2022: Seluruh identitas nama, email, dan NIM individu telah dipseudonimkan menjadi kode R01..Rn (PS = Pra-Survei, MK = MK Keamanan).', [0.40, 0.45, 0.52]);

            $kontenHalaman[] = implode("\n", $ops);
        }

        return $this->rakitPdf($kontenHalaman);
    }

    private function angka(mixed $nilai): string
    {
        if ($nilai === null || $nilai === '') {
            return '-';
        }

        return number_format((float) $nilai, 1);
    }

    /**
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    private function teks(float $x, float $y, string $font, float $ukuran, string $isi, array $rgb): string
    {
        $aman = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $isi);
        $aman = preg_replace('/[^\x20-\x7E]/', '?', $aman) ?? '';

        return sprintf(
            'BT %.2f %.2f %.2f rg /%s %.1f Tf %.1f %.1f Td (%s) Tj ET',
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $font,
            $ukuran,
            $x,
            $y,
            $aman
        );
    }

    /**
     * @param  list<string>  $daftarStreamHalaman
     */
    private function rakitPdf(array $daftarStreamHalaman): string
    {
        $objek = [];
        $objek[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objek[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        $objek[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>';

        $idBerikutnya = 5;
        $referensiHalaman = [];

        foreach ($daftarStreamHalaman as $isiStream) {
            $idHalaman = $idBerikutnya++;
            $idKonten = $idBerikutnya++;

            $referensiHalaman[] = "{$idHalaman} 0 R";
            $panjang = strlen($isiStream);

            $objek[$idHalaman] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 841.89 595.28] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents {$idKonten} 0 R >>";
            $objek[$idKonten] = "<< /Length {$panjang} >>\nstream\n{$isiStream}\nendstream";
        }

        $daftarKids = implode(' ', $referensiHalaman);
        $jumlahHalaman = count($referensiHalaman);
        $objek[2] = "<< /Type /Pages /Kids [ {$daftarKids} ] /Count {$jumlahHalaman} >>";

        ksort($objek);

        $pdf = "%PDF-1.4\n";
        $offset = [];

        foreach ($objek as $nomor => $badan) {
            $offset[$nomor] = strlen($pdf);
            $pdf .= "{$nomor} 0 obj\n{$badan}\nendobj\n";
        }

        $posisiXref = strlen($pdf);
        $ukuranXref = count($objek) + 1;

        $pdf .= "xref\n0 {$ukuranXref}\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i < $ukuranXref; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offset[$i]);
        }

        $pdf .= "trailer\n<< /Size {$ukuranXref} /Root 1 0 R >>\nstartxref\n{$posisiXref}\n%%EOF";

        return $pdf;
    }
}
