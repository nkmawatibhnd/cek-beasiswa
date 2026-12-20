<?php
// Uji jalur eksekusi fungsi cekKelayakan().
// Cara jalan (Terminal Laragon, di folder cek-beasiswa):  php tests/uji_jalur.php
require __DIR__ . '/../lib/cek.php';

// Mahasiswa dasar: memenuhi semua syarat contoh.
$M1 = ['ipk' => 3.60, 'semester' => 4, 'penghasilan' => 2000000, 'tanggungan' => 4,
       'prestasi' => true, 'organisasi' => true, 'beasiswa_lain' => false];

// Cabang (D1..D7) dikenali dari awal teks keterangan yang dihasilkan fungsi.
$peta = ['IPK minimal' => 'D1', 'Semester' => 'D2', 'Penghasilan' => 'D3', 'Tanggungan' => 'D4',
         'Punya sertifikat' => 'D5', 'Aktif di organisasi' => 'D6', 'Tidak sedang' => 'D7'];

$semua = ['ipk_min' => 3.5, 'semester_min' => 3, 'semester_max' => 7, 'penghasilan_max' => 4000000,
          'tanggungan_min' => 3, 'sertifikat_prestasi' => true, 'aktif_organisasi' => true,
          'tidak_menerima_lain' => true];
$gagal = ['ipk' => 2.0, 'semester' => 9, 'penghasilan' => 9000000, 'tanggungan' => 1,
          'prestasi' => false, 'organisasi' => false, 'beasiswa_lain' => true];

// [id, syarat beasiswa, ubahan data mahasiswa, cabang diharapkan, layak diharapkan]
$uji = [
    ['J1',  [], [], '-', true],
    ['J2',  ['ipk_min' => 3.5], [], 'D1', true],
    ['J3',  ['semester_min' => 3, 'semester_max' => 7], [], 'D2', true],
    ['J4',  ['penghasilan_max' => 4000000], [], 'D3', true],
    ['J5',  ['tanggungan_min' => 3], [], 'D4', true],
    ['J6',  ['sertifikat_prestasi' => true], [], 'D5', true],
    ['J7',  ['aktif_organisasi' => true], [], 'D6', true],
    ['J8',  ['tidak_menerima_lain' => true], [], 'D7', true],
    ['J9',  $semua, [], 'D1,D2,D3,D4,D5,D6,D7', true],
    ['J10', $semua, $gagal, 'D1,D2,D3,D4,D5,D6,D7', false],
    ['J11', ['semester_min' => 3, 'semester_max' => 7], ['semester' => 2], 'D2', false],
    ['J12', ['semester_min' => 3, 'semester_max' => 7], ['semester' => 8], 'D2', false],
    ['J13', ['semester_min' => 3], ['semester' => 1], 'D2', false],
    ['J14', ['semester_max' => 7], ['semester' => 9], 'D2', false],
];

$jumlahGagal = 0;
foreach ($uji as [$id, $syarat, $ubah, $cabangHarap, $layakHarap]) {
    $r = cekKelayakan(array_merge($M1, $ubah), ['nama' => $id, 'syarat' => $syarat]);
    $dilalui = [];
    foreach ($r['hasil'] as [, $teks]) {
        foreach ($peta as $awal => $d) {
            if (strpos($teks, $awal) === 0) $dilalui[] = $d;
        }
    }
    $cabang = $dilalui ? implode(',', $dilalui) : '-';
    $lulus = ($cabang === $cabangHarap && $r['layak'] === $layakHarap);
    if (!$lulus) $jumlahGagal++;
    printf("%-4s cabang aktual: %-21s layak aktual: %-6s | harapan: %-21s %-6s => %s\n",
        $id, $cabang, $r['layak'] ? 'ya' : 'tidak', $cabangHarap, $layakHarap ? 'ya' : 'tidak',
        $lulus ? 'LULUS' : 'GAGAL');
}
echo "\nTotal: " . count($uji) . " uji, gagal: $jumlahGagal\n";
