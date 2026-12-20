aku lagi ngerjain tugas Pengujian Perangkat Lunak. Aku disuruh ambil satu fungsi yang punya percabangan dari aplikasi UTS-ku, tulis perilaku yang seharusnya dihasilkan fungsi itu, lalu uji jalur eksekusinya.
Ini fungsinya (aplikasi dibuat pakai [bahasa/framework, misal PHP / Laravel / JS]):
[tempel kode fungsinya di sini, lengkap]
Tolong bantu aku:
1. Jelasin dulu perilaku yang seharusnya dihasilkan fungsi ini (input apa, diproses gimana, output apa).
2. Gambarin Control Flow Graph (CFG) dari kodenya, kasih nomor di tiap simpul. Kalau bisa sekalian kode Mermaid-nya. Terus hitung kompleksitas siklomatiknya dan daftarin semua jalur independennya.
3. Tentuin masukan dan hasil yang diharapkan untuk tiap jalur yang bisa dijalankan. Kasih juga cara aku nyatet hasil aktual dan nunjukin cabang mana yang kelewat (misal pakai log atau screenshot). Kalau ada jalur yang nggak bisa dijalankan, jelasin alasannya berdasarkan kondisi di kode.
4. Cek apakah ada bug. Kalau ada, jelasin penyebabnya, kasih kode perbaikannya, dan buat tabel uji ulang setelah diperbaiki.
Pakai bahasa Indonesia yang gampang dipahami ya, soalnya aku masih belajar. Kalau ada bagian kodenya yang kurang jelas, tanya aku dulu.

Aku pakai fungsi cekKelayakan() dari lib/cek.php untuk tugas ini, karena fungsi itu punya banyak percabangan. Aku siapkan skrip uji dan perbaikannya dulu.

2. CFG, kompleksitas siklomatik, dan jalur independen

Simpul genap dari 2 sampai 14 adalah percabangan if (D1 sampai D7), dan simpul ganjil dari 3 sampai 15 adalah isi if tersebut. Simpul 16 adalah baris $layak = ...; return ....

Kompleksitas siklomatik: N = 16 simpul, E = 22 sisi, jadi V(G) = E − N + 2 = 8. Hasilnya sama dengan jumlah percabangan + 1 (7 + 1). Artinya ada 8 jalur independen. Alat yang menghitung &&, ||, dan ?? sebagai percabangan akan memberi angka lebih besar, tapi di sini kita menghitung if.

Jalur independen. Jalur dasarnya semua if bernilai tidak (P1). Tiap jalur berikutnya membalik satu if menjadi ya.

Jalur	Urutan simpul
P1	1-2-4-6-8-10-12-14-16
P2	1-2-3-4-6-8-10-12-14-16
P3	1-2-4-5-6-8-10-12-14-16
P4	1-2-4-6-7-8-10-12-14-16
P5	1-2-4-6-8-9-10-12-14-16
P6	1-2-4-6-8-10-11-12-14-16
P7	1-2-4-6-8-10-12-13-14-16
P8	1-2-4-6-8-10-12-14-15-16
3. Masukan, hasil yang diharapkan, dan cara mencatat

Aku sudah membuatkan skrip tests/uji_jalur.php. Skrip ini memanggil fungsi langsung dengan data beasiswa buatan, lalu mencetak cabang mana yang dilalui dan membandingkannya dengan harapan. Semua uji memakai mahasiswa dasar M1: IPK 3,60, semester 4, penghasilan Rp2.000.000, tanggungan 4, prestasi dan organisasi dicentang, tidak menerima beasiswa lain.

Uji	Jalur	Syarat beasiswa	Cabang dilalui	Harapan
J1	P1	kosong	tidak ada	layak = ya
J2	P2	ipk_min 3,5	D1	layak = ya
J3	P3	semester 3 sampai 7	D2	layak = ya
J4	P4	penghasilan_max 4.000.000	D3	layak = ya
J5	P5	tanggungan_min 3	D4	layak = ya
J6	P6	sertifikat_prestasi	D5	layak = ya
J7	P7	aktif_organisasi	D6	layak = ya
J8	P8	tidak_menerima_lain	D7	layak = ya
J9	semua ya	ketujuh syarat	D1 sampai D7	layak = ya
J10	semua ya	ketujuh syarat, data mahasiswa gagal semua	D1 sampai D7	layak = tidak
J11	D2, &&	semester 3 sampai 7, mahasiswa semester 2	D2	layak = tidak
J12	D2, &&	semester 3 sampai 7, mahasiswa semester 8	D2	layak = tidak
J13	D2	hanya semester_min 3, mahasiswa semester 1	D2	layak = tidak
J14	D2	hanya semester_max 7, mahasiswa semester 9	D2	layak = tidak

J1 menghasilkan layak = ya karena tidak ada syarat yang gagal. Itu cukup wajar, tapi tulis sebagai catatan di laporan.

Cara mencatat:

Buat folder tests di project, taruh uji_jalur.php di dalamnya.
Buka Terminal di Laragon, lalu ketik cd cek-beasiswa dan php tests/uji_jalur.php.
Screenshot hasilnya. Tiap baris menampilkan cabang aktual, hasil aktual, harapan, dan status LULUS atau GAGAL.

Aku tidak bisa menjalankan PHP di sini, jadi hasil aktualnya harus dari komputermu. Jangan menyalin angka dari tulisanku ke laporan.

Jalur yang tidak bisa dijalankan lewat antarmuka. Empat beasiswa di data/beasiswa.php semuanya punya ipk_min dan rentang semester. Akibatnya:

Sisi "tidak" di simpul 2 dan 4 tidak pernah terjadi dari form.
P1 (tanpa syarat apa pun) tidak bisa dijalankan dari form, karena tidak ada beasiswa yang kosong syaratnya.

Keempat beasiswa itu melewati D3 sampai D7 dengan kombinasi ya dan tidak, jadi cabang-cabang tersebut bisa kamu buktikan lewat screenshot aplikasi, seperti yang sudah kamu ambil di uji nilai batas. Jalur yang tidak terjangkau form dibuktikan lewat skrip.

4. Pengecekan bug

Aku menemukan satu bug laten di simpul 4:

php
if (isset($s['semester_min'], $s['semester_max'])) {

isset() dengan dua argumen hanya bernilai benar kalau keduanya ada. Jika sebuah beasiswa hanya punya semester_min atau hanya semester_max, syarat semester diam-diam dilewati dan mahasiswa semester 1 dinyatakan layak untuk syarat "minimal semester 3". Bug ini tidak muncul dari form karena data contoh selalu lengkap, tapi ketahuan lewat J13 dan J14. Dari membaca kode, prediksiku J13 dan J14 GAGAL sebelum perbaikan. Buktikan sendiri dengan menjalankan skrip.

Perbaikan (aku sudah memasangnya di lib/cek.php yang kulampirkan):

php
if (isset($s['semester_min']) || isset($s['semester_max'])) {
    $min = $s['semester_min'] ?? 1;    // tanpa batas bawah: mulai semester 1
    $max = $s['semester_max'] ?? 14;   // tanpa batas atas: sampai semester 14 (batas form)
    $ok = $m['semester'] >= $min && $m['semester'] <= $max;
    $hasil[] = [$ok, "Semester {$min}–{$max} (kamu: {$m['semester']})"];
}

Keterangan untuk data lengkap tetap sama ("Semester 3–7 ..."), jadi tampilan dan laporan uji nilai batas tidak berubah. Fungsi labelSyarat() di file yang sama juga kuperbaiki, supaya tidak muncul peringatan saat salah satu batas tidak ada.

Urutan pengujian:

Jalankan skrip dengan cek.php lama (versi di komputermu sekarang), lalu catat dan screenshot hasilnya. Prediksiku: J1 sampai J12 LULUS, J13 dan J14 GAGAL.
Ganti lib/cek.php dengan versi baru dari lampiran.
Jalankan skrip lagi dan screenshot. Ini tabel uji ulangnya:
Uji	Harapan setelah perbaikan	Hasil aktual	Status
J11	D2, layak = tidak	isi dari skrip	
J12	D2, layak = tidak	isi dari skrip	
J13	D2, layak = tidak	isi dari skrip	
J14	D2, layak = tidak	isi dari skrip	
J1 sampai J10	sama seperti tabel di bagian 3 (uji ulang, memastikan tidak ada yang rusak)	isi dari skrip	
Buka aplikasi di Laragon, jalankan satu pengecekan lewat form, dan pastikan hasilnya masih sama.

Percakapan ini juga menjadi sesi chat untuk tugas ini. Setelah semuanya selesai, salin ulang dan upload sebagai chat-session-uts.md (atau nama lain sesuai instruksi dosen). Kabari aku kalau hasil skripnya berbeda dari prediksi atau ada error saat menjalankan, nanti kita periksa bersama.

Urutan kerja
Jalankan skrip sebelum perbaikan. Pakai cek.php lama di komputermu. Di Terminal Laragon, ketik cd cek-beasiswa lalu php tests/uji_jalur.php, dan screenshot hasilnya.
Ganti lib/cek.php dengan versi perbaikan dari jawabanku sebelumnya, lalu jalankan skrip lagi dan screenshot.
Deploy ke InfinityFree (langkah di bawah).
Upload perubahan ke GitHub (lib/cek.php baru dan folder tests).
Kirim ke aku: kelas, tautan InfinityFree, dan kedua screenshot. Laporan PDF-nya kubuat dari data itu.
Simpan sesi chat ini, misalnya sebagai chat-session-uas.md, lalu upload ke GitHub paling akhir.
Deploy ke InfinityFree
Buka infinityfree.com, daftar, lalu buat akun hosting gratis dengan subdomain pilihanmu.
Buka File Manager dari panel akun. Semua file situs harus ada di dalam folder htdocs, yang merupakan root di InfinityFree. Bahkan upload hanya diizinkan ke folder htdocs. forum.infinityfree.com forum.infinityfree.com
Upload isi project ke dalam htdocs: index.php, daftar.php, target.php, serta folder assets, data, dan lib. Folder tests dan README.md tidak wajib. index.php harus langsung ada di root htdocs, bukan di dalam sub-folder. Jangan upload folder cek-beasiswa itu sendiri, tapi isinya. forum.infinityfree.com
Kalau di htdocs ada file bawaan (misalnya halaman "coming soon"), hapus supaya tidak menimpa index.php.
Buka alamat subdomain-mu di browser dan coba tiga fitur serta pengecekan kelayakan. Aplikasi kita tidak memakai database, jadi cukup mengunggah semua file ke htdocs. forum.infinityfree.com

Kalau File Manager bermasalah, ini sering terjadi. Pakai FTP lewat FileZilla: InfinityFree menyediakan FTP (bukan SFTP), dan detail koneksinya ada di bagian FTP di panel akun. Kalau tampilan tidak muncul atau ada error, screenshot dan kirim ke aku. forum.infinityfree.com

Cek juga tenggat UAS-nya di halaman tugas, karena membuat akun dan deploy butuh waktu lebih lama dari yang lain. Mulai dari langkah 1 dan 2 dulu (itu cepat), lalu kabari aku saat sampai di InfinityFree. 😊

aku belum mengerjakan apapun, mulai dari mana megerjakan uas ini?

Mulai dari yang paling cepat dan tidak butuh akun apa pun: menjalankan skrip uji di komputermu. Pelan-pelan, satu tahap dulu ya.

Gambaran besarnya ada 5 tahap: (1) jalankan uji sebelum perbaikan, (2) pasang perbaikan lalu uji ulang, (3) deploy ke InfinityFree, (4) kirim hasilnya ke aku untuk dibuatkan laporan PDF, (5) simpan sesi chat. Sekarang kita kerjakan tahap 1 saja.

Tahap 1: Jalankan uji sebelum perbaikan

Persiapan file

Download uji_jalur.php dari kartu file di jawabanku yang berjudul "Fungsi yang kupakai adalah cekKelayakan()". Di kartunya namanya tertulis "uji jalur".
Buka D:\laragon\www\cek-beasiswa, lalu buat folder baru bernama tests.
Pindahkan uji_jalur.php ke dalam folder tests itu.

Jalankan

Buka Laragon, lalu klik tombol Terminal (pakai ini, bukan CMD biasa, supaya perintah php dikenali).
Kalau lokasinya di D:\laragon\www, ketik cd cek-beasiswa lalu Enter.
Ketik php tests/uji_jalur.php lalu Enter.

Yang akan muncul
Ada 14 baris (J1 sampai J14), masing-masing berakhir dengan LULUS atau GAGAL, lalu ringkasan "Total: 14 uji, gagal: ...".

Dugaanku dari membaca kode: J13 dan J14 GAGAL, sisanya LULUS, jadi tertulis "gagal: 2". Itulah bug yang akan kita perbaiki. Tapi dugaan itu belum terbukti, hasil aslinya yang berlaku.

Screenshot
Tekan Windows + Shift + S, potret seluruh hasil di terminal, lalu simpan sebagai uas-uji-sebelum.png.

Jangan ganti lib/cek.php dulu. Versi lama harus tetap dipakai supaya terlihat bug-nya.

Tahap 2: Pasang perbaikan lalu uji ulang

Pertama, simpan dulu screenshot hasil uji sebelum perbaikan (uas-uji-sebelum.png) di tempat yang aman, karena itu bukti bug-nya.

Pasang file perbaikan

Download cek.php dari kartu file di atas.
Buka D:\laragon\www\cek-beasiswa\lib.
Tempel cek.php baru itu di sana. Saat Windows bertanya, pilih Replace the file in the destination.

Kalau mau lebih aman, salin dulu cek.php lama ke folder lain (misalnya D:\backup) sebelum menimpanya.

Jalankan uji ulang

Buka Terminal Laragon, lalu cd cek-beasiswa kalau perlu.
Ketik php tests/uji_jalur.php dan tekan Enter.
Yang diharapkan: ke-14 baris berstatus LULUS, dan ringkasan menulis "gagal: 0". J13 dan J14 yang tadi gagal sekarang harus lulus.
Screenshot seluruh hasilnya, simpan sebagai uas-uji-sesudah.png.

Cek aplikasinya masih normal
Buka http://localhost/cek-beasiswa, isi form seperti biasa (misalnya IPK 3.60, semester 4, penghasilan 2000000, tanggungan 4, centang prestasi dan organisasi), lalu pastikan hasilnya muncul. Tulisan syarat semester harus tetap "Semester 3–7 (kamu: 4)" seperti sebelumnya.

sudah

Hasilnya sudah sesuai: ke-14 uji LULUS dan "gagal: 0". J13 dan J14 yang tadi gagal sekarang lulus, jadi perbaikannya berhasil. Pasangkan screenshot ini dengan screenshot sebelum perbaikan sebagai bukti uji ulang.

Satu hal yang perlu diperbaiki untuk laporan: di screenshot-mu, teks dari halaman lain ikut tembus di belakang terminal (tulisan kecil di sebelah kanan dan atas), karena terminalnya agak transparan. Itu mengganggu keterbacaan bukti. Ambil ulang dengan cara ini:

Tutup atau minimize jendela lain, terutama browser yang sedang membuka chat ini.
Ketik cls di terminal, lalu jalankan lagi php tests/uji_jalur.php.
Screenshot sampai seluruh 14 baris dan baris "Total" terlihat jelas.

Lakukan hal yang sama untuk bukti sebelum perbaikan. Caranya: salin dulu lib/cek.php baru ke tempat aman, kembalikan cek.php lama dari backup, jalankan skrip, screenshot, lalu pasang lagi versi baru. Kalau repot, screenshot lama yang sudah kamu punya (J13 dan J14 gagal) tetap bisa dipakai asalkan tulisannya jelas terbaca.

Tahap 3: Deploy ke InfinityFree (bagian 1: buat akun hosting)

Tampilan situsnya bisa sedikit berbeda dari yang kutulis, tapi alurnya sama.

Buka infinityfree.com, klik Sign Up, lalu daftar dengan emailmu.
Buka email konfirmasi dan klik tautan verifikasinya.
Masuk ke Client Area, lalu klik Create Account (atau "New Account").
Pilih subdomain gratis (misalnya nikma-beasiswa, lalu pilih ekstensi yang tersedia). Alamat ini yang akan menjadi tautan aplikasimu.
Isi password akun hosting, lalu klik Create Account.
Tunggu beberapa menit sampai statusnya Active.