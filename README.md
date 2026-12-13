# Cek Kelayakan Beasiswa

Aplikasi web PHP sederhana untuk mengecek beasiswa mana saja yang syaratnya sudah dipenuhi seorang mahasiswa.

## Masalah yang diselesaikan

**Siapa yang mengalami:** mahasiswa yang ingin mendaftar beasiswa, terutama mahasiswa baru dan mahasiswa dari keluarga kurang mampu.

**Masalahnya:** setiap beasiswa punya syarat berbeda (IPK, semester, penghasilan orang tua, jumlah tanggungan, prestasi, organisasi). Mahasiswa harus membaca banyak pengumuman satu per satu untuk tahu apakah mereka memenuhi syarat, sehingga sering melewatkan beasiswa yang sebenarnya bisa didaftar.

**Yang ingin dipermudah:** cukup isi data diri sekali, lalu langsung melihat daftar beasiswa yang memenuhi syarat beserta alasan syarat mana yang lolos dan mana yang belum.

## Fitur utama

Form pengecekan kelayakan: mahasiswa mengisi IPK, semester, penghasilan orang tua, jumlah tanggungan, dan status prestasi/organisasi/beasiswa lain. Aplikasi mencocokkan data tersebut dengan semua beasiswa dan menampilkan hasil per syarat (✓ / ✗). Tidak perlu login.

Data beasiswa adalah **data contoh (fiktif)** yang disimpan di `data/beasiswa.php`.

## Struktur folder

```
cek-beasiswa/
├── index.php          # halaman form + hasil
├── lib/cek.php        # logika pengecekan kelayakan
├── data/beasiswa.php  # data contoh beasiswa
└── assets/style.css   # tampilan
```

## Cara menjalankan

1. Pastikan PHP 7.4 atau lebih baru sudah terpasang (cek dengan `php -v`). Bisa juga memakai XAMPP/Laragon.
2. Clone repositori ini:
   ```
   git clone https://github.com/USERNAME/cek-beasiswa.git
   cd cek-beasiswa
   ```
3. Jalankan server bawaan PHP:
   ```
   php -S localhost:8000
   ```
4. Buka `http://localhost:8000` di browser.

Jika memakai XAMPP, salin folder `cek-beasiswa` ke `htdocs`, lalu buka `http://localhost/cek-beasiswa`.

## Contoh data untuk dicoba

| IPK | Semester | Penghasilan ortu | Tanggungan | Prestasi | Organisasi | Hasil |
|---|---|---|---|---|---|---|
| 3.60 | 4 | 2000000 | 4 | ✓ | ✓ | Layak 4 beasiswa |
| 3.10 | 2 | 5000000 | 2 | – | ✓ | Layak 1 beasiswa |

## Bukti fitur berjalan

![Screenshot](screenshot.png)

## Penggunaan LLM

Aplikasi ini dibuat dengan bantuan Claude (Anthropic). Salinan sesi chat: [chat-session.md](chat-session.md)
