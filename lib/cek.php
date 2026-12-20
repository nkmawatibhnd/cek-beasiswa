<?php
function rupiah(int $n): string {
    return 'Rp' . number_format($n, 0, ',', '.');
}

/**
 * Mengecek satu mahasiswa terhadap satu beasiswa.
 * Mengembalikan ['layak' => bool, 'hasil' => [[bool lolos, string keterangan], ...]]
 */
function cekKelayakan(array $m, array $b): array {
    $s = $b['syarat'];
    $hasil = [];

    if (isset($s['ipk_min'])) {
        $hasil[] = [$m['ipk'] >= $s['ipk_min'],
            "IPK minimal {$s['ipk_min']} (kamu: {$m['ipk']})"];
    }
    if (isset($s['semester_min']) || isset($s['semester_max'])) {
        $min = $s['semester_min'] ?? 1;    // tanpa batas bawah: mulai semester 1
        $max = $s['semester_max'] ?? 14;   // tanpa batas atas: sampai semester 14 (batas form)
        $ok = $m['semester'] >= $min && $m['semester'] <= $max;
        $hasil[] = [$ok, "Semester {$min}–{$max} (kamu: {$m['semester']})"];
    }
    if (isset($s['penghasilan_max'])) {
        $hasil[] = [$m['penghasilan'] <= $s['penghasilan_max'],
            'Penghasilan orang tua maksimal ' . rupiah($s['penghasilan_max']) . ' (kamu: ' . rupiah($m['penghasilan']) . ')'];
    }
    if (isset($s['tanggungan_min'])) {
        $hasil[] = [$m['tanggungan'] >= $s['tanggungan_min'],
            "Tanggungan keluarga minimal {$s['tanggungan_min']} orang (kamu: {$m['tanggungan']})"];
    }
    if (!empty($s['sertifikat_prestasi'])) {
        $hasil[] = [$m['prestasi'], 'Punya sertifikat prestasi'];
    }
    if (!empty($s['aktif_organisasi'])) {
        $hasil[] = [$m['organisasi'], 'Aktif di organisasi kemahasiswaan'];
    }
    if (!empty($s['tidak_menerima_lain'])) {
        $hasil[] = [!$m['beasiswa_lain'], 'Tidak sedang menerima beasiswa lain'];
    }

    $layak = !in_array(false, array_column($hasil, 0), true);
    return ['layak' => $layak, 'hasil' => $hasil];
}

/** Mengubah syarat sebuah beasiswa menjadi daftar kalimat yang mudah dibaca. */
function labelSyarat(array $s): array {
    $l = [];
    if (isset($s['ipk_min'])) $l[] = "IPK minimal {$s['ipk_min']}";
    if (isset($s['semester_min']) || isset($s['semester_max'])) $l[] = 'Semester ' . ($s['semester_min'] ?? 1) . '–' . ($s['semester_max'] ?? 14);
    if (isset($s['penghasilan_max'])) $l[] = 'Penghasilan orang tua maksimal ' . rupiah($s['penghasilan_max']);
    if (isset($s['tanggungan_min'])) $l[] = "Tanggungan minimal {$s['tanggungan_min']} orang";
    if (!empty($s['sertifikat_prestasi'])) $l[] = 'Punya sertifikat prestasi';
    if (!empty($s['aktif_organisasi'])) $l[] = 'Aktif di organisasi';
    if (!empty($s['tidak_menerima_lain'])) $l[] = 'Tidak sedang menerima beasiswa lain';
    return $l;
}

/**
 * IPS (nilai semester ini) minimal agar IPK kumulatif mencapai target.
 * Rumus: (target × total SKS − IPK × SKS lalu) ÷ SKS semester ini
 */
function ipsDibutuhkan(float $ipk, int $sksLalu, int $sksIni, float $target): float {
    return ($target * ($sksLalu + $sksIni) - $ipk * $sksLalu) / $sksIni;
}
