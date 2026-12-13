<?php
// Data contoh beasiswa (fiktif, hanya untuk demo).
// Penghasilan dalam rupiah per bulan.
return [
    [
        'nama' => 'Beasiswa Bantuan Pendidikan Daerah',
        'penyelenggara' => 'Pemda (contoh)',
        'syarat' => [
            'ipk_min' => 2.75,
            'semester_min' => 1,
            'semester_max' => 8,
            'penghasilan_max' => 4000000,
            'tidak_menerima_lain' => true,
        ],
    ],
    [
        'nama' => 'Beasiswa Prestasi Akademik',
        'penyelenggara' => 'Kampus (contoh)',
        'syarat' => [
            'ipk_min' => 3.50,
            'semester_min' => 3,
            'semester_max' => 7,
            'sertifikat_prestasi' => true,
        ],
    ],
    [
        'nama' => 'Beasiswa Aktivis Organisasi',
        'penyelenggara' => 'Yayasan Nusantara Cerdas (contoh)',
        'syarat' => [
            'ipk_min' => 3.00,
            'semester_min' => 2,
            'semester_max' => 6,
            'aktif_organisasi' => true,
        ],
    ],
    [
        'nama' => 'Beasiswa Keluarga Prasejahtera',
        'penyelenggara' => 'Yayasan Peduli Ilmu (contoh)',
        'syarat' => [
            'ipk_min' => 2.50,
            'semester_min' => 1,
            'semester_max' => 8,
            'penghasilan_max' => 2500000,
            'tanggungan_min' => 3,
        ],
    ],
];
