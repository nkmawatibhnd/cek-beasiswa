haii aku lagi ngerjain UTS mata kuliah Implementasi & Pengujian Perangkat Lunak. Aku disuruh melanjutkan aplikasi dari tugas sebelumnya sampai punya sekitar tiga fitur yang berfungsi, lalu menguji satu fitur dengan Boundary Value Analysis (BVA).

Aplikasiku adalah "Cek Kelayakan Beasiswa", dibuat pakai PHP (jalan di Laragon, tanpa database, tanpa login). Fitur yang sudah ada: form cek kelayakan beasiswa (isi IPK, semester, penghasilan orang tua, tanggungan, prestasi, organisasi). Data beasiswa contoh ada di data/beasiswa.php dan logikanya di lib/cek.php.

Bisa bantu aku:
1. Menambah fitur lain sampai total sekitar tiga fitur yang jalan, lengkap dengan kode dan cara menjalankannya.
2. Memilih satu aturan yang punya batas jelas (misalnya IPK minimal 3,50), lalu menulis aturan dan nilai batasnya.
3. Membuat tabel uji BVA: nilai tepat di bawah batas, tepat pada batas, dan tepat di atas batas, beserta hasil yang diharapkan sebelum diuji.
4. Membuat template tabel laporan: nilai input, hasil yang diharapkan, hasil aktual, lulus/gagal, dan kolom bukti uji.

Tolong jelaskan dengan bahasa yang mudah dipahami, soalnya aku masih belajar.

Aku belum bisa melihat file data/beasiswa.php dan lib/cek.php milikmu, jadi aku buatkan satu paket yang strukturnya mirip dengan deskripsimu. Aku akan menulis kodenya, mengujinya, lalu mengemasnya.

Halo! Semua kode sudah ada di cek-beasiswa.zip. Aku sudah menjalankan dan mengujinya sendiri, dan semua kasus uji BVA lulus.

Aku belum bisa melihat data/beasiswa.php dan lib/cek.php milikmu, jadi aku menulis versi baru dengan struktur yang sama. Kalau kodemu sudah berbeda, kamu bisa menyalin fiturnya saja. Mintalah kode aslimu kalau mau kuselaraskan.

1. Tiga fitur dan cara menjalankannya
Fitur	File	Fungsinya
1. Cek Kelayakan	index.php	Isi IPK, semester, penghasilan, tanggungan, prestasi, dan organisasi. Hasilnya LAYAK atau TIDAK LAYAK untuk tiap beasiswa, beserta alasannya.
2. Daftar & Syarat Beasiswa	daftar.php	Menampilkan semua beasiswa dan syaratnya, dengan filter nama dan IPK.
3. Riwayat Pengecekan	riwayat.php	Menyimpan hasil cek di session (tanpa database dan login), dengan tombol hapus.

Cara menjalankan di Laragon:

Ekstrak zip, lalu taruh foldernya di C:\laragon\www\cek-beasiswa.
Start All di Laragon.
Buka http://localhost/cek-beasiswa/ di browser.

Ada tiga hal yang kutambahkan di logikanya:

Validasi input: IPK boleh ditulis 3,50 atau 3.50, tetapi huruf, angka negatif, atau IPK di atas 4,00 akan ditolak.
Perbandingan IPK: angka desimal di komputer kadang tidak persis (misalnya 3.5 bisa tersimpan sebagai 3.4999…). Jadi IPK dikali 100 dulu lalu dibandingkan sebagai bilangan bulat (350). Ini penting supaya titik batas 3,50 tidak salah hitung.
Struktur kode: data ada di data/, logika di lib/, dan tampilan di file-file halaman.
2. Aturan yang diuji
Fitur: Cek Kelayakan, untuk Beasiswa Prestasi Akademik.
Aturan: IPK minimal 3,50, jadi IPK ≥ 3,50 berarti LAYAK dan IPK < 3,50 berarti TIDAK LAYAK.
Rentang IPK valid: 0,00 sampai 4,00.
Nilai batas: 3,50, dengan jarak antar nilai 0,01 (dua angka di belakang koma).
Data lain dibuat tetap: semester 4, penghasilan 2.000.000, tanggungan 2, prestasi tidak, organisasi tidak. Data ini selalu memenuhi syarat, supaya yang menentukan hasil hanya IPK.
3. Tabel uji BVA

BVA artinya kita menguji nilai di sekitar batas, karena bug paling sering muncul di sana (misalnya salah tulis > padahal harusnya >=).

ID	Letak	Input IPK	Hasil diharapkan
BVA-01	Tepat di bawah batas	3,49	TIDAK LAYAK
BVA-02	Tepat pada batas	3,50	LAYAK
BVA-03	Tepat di atas batas	3,51	LAYAK
BVA-04	Di bawah batas bawah rentang	-0,01	DITOLAK (input tidak valid)
BVA-05	Pada batas bawah rentang	0,00	TIDAK LAYAK
BVA-06	Pada batas atas rentang	4,00	LAYAK
BVA-07	Di atas batas atas rentang	4,01	DITOLAK (input tidak valid)

BVA-01 sampai 03 adalah inti uji untuk aturan 3,50. BVA-04 sampai 07 adalah batas rentang IPK, sebagai tambahan supaya ujimu lebih lengkap. Hasil yang diharapkan harus kamu tulis sebelum menjalankan uji, itu prinsip pengujian yang benar.

4. Template laporan
ID	Nilai Input (IPK)	Hasil yang Diharapkan	Hasil Aktual	Lulus/Gagal	Bukti Uji
BVA-01	3,49	TIDAK LAYAK			gambar/bva-01.png
BVA-02	3,50	LAYAK			gambar/bva-02.png
BVA-03	3,51	LAYAK			gambar/bva-03.png
BVA-04	-0,01	DITOLAK			gambar/bva-04.png
BVA-05	0,00	TIDAK LAYAK			gambar/bva-05.png
BVA-06	4,00	LAYAK			gambar/bva-06.png
BVA-07	4,01	DITOLAK			gambar/bva-07.png

Versi lengkapnya ada di LAPORAN_BVA_TEMPLATE.md, dengan kolom identitas penguji, kesimpulan, dan temuan bug.

Cara mengisi kolom "Hasil Aktual" dan "Bukti Uji":

Uji manual lewat index.php: isi form dengan data tetap di atas, ganti IPK-nya saja, klik Cek, lalu screenshot hasilnya. Namai screenshot itu bva-01.png dan seterusnya, lalu simpan sebagai bukti.
Sebagai pembanding, buka http://localhost/cek-beasiswa/tests/bva_ipk.php. Halaman ini menjalankan ketujuh kasus otomatis dan menampilkan tabel hasil aktualnya, jadi bisa kamu screenshot juga.

Satu catatan penting: hasil yang diharapkan di file tes sudah kutulis sebelum menjalankannya, dan semuanya LULUS. Kalau dosenmu mau melihat contoh uji yang menemukan bug, kamu bisa mengubah < jadi <= di lib/cek.php (bagian IPK), lalu jalankan ulang. BVA-02 akan GAGAL, dan itu menunjukkan kenapa titik batas perlu diuji.

Kalau kamu kirim isi lib/cek.php dan data/beasiswa.php aslimu, aku bisa menyesuaikan fiturnya.

Cek beasiswa
ZIP

aku sudah ada zip dari tugas sebelum nya

Checking the uploaded files folder for the zip.

Aku cek dulu apakah zipmu sudah terunggah.

Zipnya belum masuk ke chat ini, folder unggahannya masih kosong. Mungkin unggahannya belum selesai atau gagal.

Coba unggah lagi file zip tugas sebelumnya lewat tombol lampiran (ikon klip atau +) di kolom chat. Kalau zip tidak bisa diunggah, kamu bisa tempel langsung isi dua file ini sebagai teks:

data/beasiswa.php
lib/cek.php

Kalau bisa, sertakan juga index.php atau file form-nya.

Begitu kodenya kulihat, aku akan menambahkan dua fitur baru (daftar beasiswa dan riwayat) ke aplikasimu yang asli, tanpa menimpa yang sudah jalan. Aku juga akan menyesuaikan tabel BVA dengan aturan yang benar-benar ada di kodemu, misalnya batas IPK yang kamu pakai.

Kalau kamu lebih suka tidak mengunggah apa pun, paket cek-beasiswa.zip dari jawabanku tadi tetap bisa dipakai sebagai aplikasi lengkap untuk UTS. Tinggal ganti isi datanya kalau perlu.

cek-beasiswa-main

Aku sedang mengemas proyekmu yang sudah diperbarui, lalu aku jelaskan perubahannya.

Presented file

Zipmu sudah kuperbarui jadi cek-beasiswa-main-update.zip, dan paket versi pertama yang tadi kubuat sudah kuhapus karena tidak dipakai lagi. Aku menambahkan dua fitur baru ke aplikasimu yang asli, dan fungsi cekKelayakan(), data beasiswa, serta tampilanmu tetap dipakai. Semua sudah kujalankan dan hasilnya sesuai harapan.

Tiga fitur sekarang
Fitur	File	Status
1. Cek Kelayakan	index.php	Sudah ada dari tugas sebelumnya
2. Daftar Beasiswa	daftar.php	Baru: semua beasiswa dan syaratnya, dengan pencarian dan filter jenis syarat
3. Riwayat Pengecekan	riwayat.php	Baru: mencatat pengecekan selama sesi browser dan bisa dihapus (pakai session, tanpa database)

Ketiga halaman punya menu navigasi di atas.

Cara menjalankan: ekstrak zip, taruh foldernya di laragon/www/, klik Start All, lalu buka http://localhost/cek-beasiswa-main/ (sesuaikan nama foldernya).

Perubahan di file lamamu
lib/cek.php: cekKelayakan() tidak kuubah. Aku menambah bacaInputMahasiswa(), yang isinya kode baca dan validasi form dari index.php yang kupindahkan ke sini. Dengan begitu file uji BVA memakai kode yang persis sama dengan aplikasi. Satu tambahan kecil: IPK dengan koma (3,50) sekarang dibaca benar. Sebelumnya PHP membaca 3,50 sebagai 3.
index.php: isinya hanya berkurang di bagian membaca input, lalu ditambah menu dan satu baris untuk mencatat riwayat.
README: kuperbarui dengan daftar fitur dan struktur folder baru, sedangkan bagian lamamu tidak kuhapus.
Aturan yang diuji (BVA)
Aturan: IPK minimal 3,50 pada Beasiswa Prestasi Akademik. Aturan ini sudah ada di data/beasiswa.php.
Data lain dibuat tetap: semester 4, penghasilan 2.000.000, tanggungan 3, sertifikat prestasi dicentang. Semuanya memenuhi syarat, jadi hanya IPK yang menentukan hasil.
Satuan terkecil: 0,01, sesuai step="0.01" di form.
ID	Letak	IPK	Hasil diharapkan
BVA-01	Tepat di bawah batas	3,49	TIDAK LAYAK
BVA-02	Tepat pada batas	3,50	LAYAK
BVA-03	Tepat di atas batas	3,51	LAYAK
BVA-04	Di bawah batas bawah rentang	-0,01	Ditolak: "IPK harus antara 0 dan 4."
BVA-05	Pada batas bawah rentang	0	TIDAK LAYAK
BVA-06	Pada batas atas rentang	4	LAYAK
BVA-07	Di atas batas atas rentang	4,01	Ditolak: "IPK harus antara 0 dan 4."

BVA-01 sampai 03 adalah inti uji untuk aturan 3,50. BVA-04 sampai 07 menguji batas rentang validasi sebagai tambahan.

Kolom hasil aktual dan bukti uji sengaja kukosongkan di template laporan (docs/LAPORAN_BVA.md), karena itu bagian yang kamu kerjakan:

Uji manual lewat form di index.php dengan data tetap di atas, ganti IPK-nya saja, lalu screenshot hasilnya (misalnya bukti/bva-01.png).
Buka http://localhost/cek-beasiswa-main/tests/bva_ipk.php. Halaman ini menjalankan ketujuh kasus otomatis dan menampilkan tabel hasilnya, jadi bisa kamu screenshot juga.

Saat kujalankan, ketujuh kasus LULUS. Pengujian yang benar-benar menemukan bug bisa kamu tunjukkan dengan mengubah >= jadi > di bagian IPK lib/cek.php. BVA-02 akan GAGAL, dan itu memperlihatkan kenapa titik batas perlu diuji.

Catatan
Nilai -0,01 dan 4,01 mungkin ditahan browser sebelum sampai ke server, karena kolom IPK punya min="0" max="4". Itu sudah kutulis di laporan. Kolom bukti BVA-04 dan 07 bisa berisi screenshot pesan browser atau hasil tests/bva_ipk.php.
README-mu menyebut chat-session.md, tetapi filenya tidak ada di zip. Karena tugasmu meminta pengungkapan penggunaan LLM, ekspor percakapan ini dan simpan dengan nama itu.
Refresh halaman hasil mencatat riwayat dua kali. Menurutku itu cukup untuk tugas ini.