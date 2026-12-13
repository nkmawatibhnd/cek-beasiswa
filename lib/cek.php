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
    if (isset($s['semester_min'], $s['semester_max'])) {
        $ok = $m['semester'] >= $s['semester_min'] && $m['semester'] <= $s['semester_max'];
        $hasil[] = [$ok, "Semester {$s['semester_min']}–{$s['semester_max']} (kamu: {$m['semester']})"];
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
