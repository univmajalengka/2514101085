# Wisata Pangalengan - Landing Page Promosi Objek Wisata

Landing page statis **single-file HTML** untuk promosi objek wisata di Pangalengan, Jawa Barat.

## 📁 Struktur

```
2514101085/
├── README.md
└── PABW/
    ├── Tugas 1/
    │   ├── assets/
    │   │   ├── img/
    │   │   │   ├── about.jpg
    │   │   │   ├── gallery-1.jpg ~ gallery-4.jpg
    │   │   │   ├── hero.jpg
    │   │   │   └── package-1.jpg ~ package-3.jpg
    │   │   └── video/
    │   │       └── wisata.mp4
    │   └── index.html   ← Semua CSS + JS inline (1 file saja)
    ├── Tugas 2/
    │   └── hitung_diskon.php   ← Program PHP hitung diskon
    ├── Tugas 3/
    │   ├── index.php                  ← Daftar calon siswa
    │   ├── form-daftar.php            ← Form pendaftaran
    │   ├── proses-pendaftaran-2.php   ← Proses simpan data
    │   ├── koneksi.php                ← Koneksi database
    │   ├── calon_siswa.sql            ← Skema database
    │   └── LAPORAN_ERROR.pdf          ← Laporan perbaikan error
    └── Tugas_Akhir_Capstone/
        ├── index.php                  ← Beranda: paket wisata + video promosi
        ├── pemesanan.php              ← Form pemesanan (tambah/edit)
        ├── proses_pemesanan.php       ← Proses simpan/edit pesanan
        ├── daftar_pesanan.php         ← Tabel daftar pesanan
        ├── hapus_pesanan.php          ← Proses hapus pesanan
        ├── koneksi.php                ← Koneksi database + tarif layanan
        ├── fungsi.php                 ← Fungsi bantuan (rupiah, hitung, dll.)
        ├── database.sql               ← Skema database wisata_pangalengan
        ├── partials/                  ← Header (CSS, banner, navbar) & footer
        └── assets/img/                ← Gambar paket wisata & banner
```

## ✨ Fitur (Tugas 1 - Landing Page)

- **Navbar** - Menu navigasi responsif (hamburger di mobile)
- **Hero** - Judul + CTA ke Paket Wisata & Galeri
- **Tentang** - Deskripsi wisata + fitur unggulan
- **Galeri** - Grid foto kegiatan wisata + lightbox
- **Video** - YouTube embed responsif
- **Paket Wisata** - 3 paket (Hemat, Keluarga, Rombongan)
- **Kontak** - Info lokasi/telepon/email/WA + form simulasi
- **Footer** - Navigasi + sosial media
- **Responsive** - Mobile-first, smooth scroll, animasi fade-up

## 🖼️ Ganti Placeholder dengan Foto Asli

Saat ini foto diganti dengan placeholder. Untuk menambah foto asli:

1. Download foto dari Google Drive: https://drive.google.com/drive/folders/1Vu-oIuxk8i9Fhp4IaePqUdYt08CXjnqs
2. Konversi HEIC → JPG
3. Upload foto ke `PABW/Tugas 1/assets/img/` dengan nama:
   - `about.jpg`, `gallery-1.jpg` ~ `gallery-4.jpg`, `package-1.jpg` ~ `package-3.jpg`
4. Edit `PABW/Tugas 1/index.html`, ganti placeholder `<div class="placeholder-img">` menjadi `<img src="assets/img/xxx.jpg">`

## 🎬 Video

Ganti `src` iframe di section `#video` di `PABW/Tugas 1/index.html` dengan link YouTube embed Anda:
```html
<iframe src="https://www.youtube.com/embed/VIDEO_ID_ANDA" ...></iframe>
```

## 🚀 Cara Menjalankan

Buka `PABW/Tugas 1/index.html` langsung di browser. Tidak perlu server.

## 🛠️ Teknologi

- HTML5 + CSS3 (inline) + Vanilla JavaScript (inline)
- Google Fonts: Poppins
- Bootstrap Icons (CDN)
- Single-file, tanpa build tools

## 💻 Tugas 2 - Program Diskon

File `PABW/Tugas 2/hitung_diskon.php` adalah program PHP sederhana untuk menghitung diskon.

## 🧾 Tugas 3 - Pendaftaran Calon Siswa (PHP + MySQL)

Aplikasi pendaftaran calon siswa baru (studi kasus SMK Coding) dengan PHP dan MySQL:

- `index.php` - Menampilkan daftar calon siswa
- `form-daftar.php` - Form input pendaftaran
- `proses-pendaftaran-2.php` - Memproses dan menyimpan data ke database
- `koneksi.php` - Koneksi ke database `pendaftaran_siswa`
- `calon_siswa.sql` - Skema database (import dulu sebelum menjalankan)
- `LAPORAN_ERROR.pdf` - Laporan perbaikan error

### Cara Menjalankan

1. Jalankan Apache + MySQL (XAMPP/Laragon)
2. Import `PABW/Tugas 3/calon_siswa.sql` ke phpMyAdmin (database: `pendaftaran_siswa`)
3. Sesuaikan user/password database di `PABW/Tugas 3/koneksi.php` jika perlu
4. Buka `PABW/Tugas 3/index.php` lewat `http://localhost/...`

## 🏆 Tugas Akhir Capstone - Aplikasi Pemesanan Paket Wisata (PHP + MySQL)

Aplikasi web pemesanan paket wisata **Wisata Pangalengan** di folder `PABW/Tugas_Akhir_Capstone/`:

- **Beranda (`index.php`)** - Banner, menu navigasi (Beranda, Daftar Paket Wisata, Modifikasi Pesanan), grid paket wisata dari database, dan sidebar 2 video promosi YouTube.
- **Form Pemesanan (`pemesanan.php`)** - Input Nama Pemesan, Nomor HP/Telp, Tanggal Pesan, Waktu Pelaksanaan (hari), checkbox layanan Penginapan (Rp 1.000.000) / Transportasi (Rp 1.200.000) / Servis-Makanan (Rp 500.000), Jumlah Peserta, Harga Paket Perjalanan & Jumlah Tagihan (otomatis, readonly), tombol Simpan, Hitung, Reset. Mendukung mode edit via `?id=`.
- **Proses (`proses_pemesanan.php`)** - Validasi server, hitung ulang harga & total, `INSERT`/`UPDATE` dengan prepared statement.
- **Daftar Pesanan (`daftar_pesanan.php`)** - Tabel Nama, Phone, Jumlah Peserta, Jumlah Hari, Akomodasi, Transportasi, Service/Makanan, Harga Paket, Total Tagihan, Aksi (Edit / Hapus dengan konfirmasi).
- **Hapus (`hapus_pesanan.php`)** - Hapus pesanan via `POST` dengan prepared statement.

**Aturan hitung:**
- `Harga Paket Perjalanan` = total layanan yang dipilih
- `Jumlah Tagihan` = `Jumlah Hari × Jumlah Peserta × Harga Paket Perjalanan`

**Database:** `wisata_pangalengan` (tabel `paket_wisata`, `video_promosi`, `pemesanan`) - skema & data awal ada di `PABW/Tugas_Akhir_Capstone/database.sql`.

### Cara Menjalankan

1. Jalankan Apache + MySQL (Laragon)
2. Import `PABW/Tugas_Akhir_Capstone/database.sql` (lewat HeidiSQL/phpMyAdmin, atau `mysql -u root < database.sql`)
3. Sesuaikan user/password database di `PABW/Tugas_Akhir_Capstone/koneksi.php` jika perlu (default Laragon: root, tanpa password)
4. Letakkan folder di `C:\laragon\www\` atau buat junction, lalu buka `http://localhost/tugas_akhir_capstone/`
5. Dokumentasi lengkap: lihat [`PABW/Tugas_Akhir_Capstone/README.md`](PABW/Tugas_Akhir_Capstone/README.md)

## 📄 Lisensi

MIT License - Bebas digunakan untuk tugas kuliah / project pribadi.

---

**Dibuat untuk:** Tugas Mahasiswa NIM 2514101085 - Universitas Majalengka
