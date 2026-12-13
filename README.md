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
    └── Tugas 3/
        ├── index.php                  ← Daftar calon siswa
        ├── form-daftar.php            ← Form pendaftaran
        ├── proses-pendaftaran-2.php   ← Proses simpan data
        ├── koneksi.php                ← Koneksi database
        ├── calon_siswa.sql            ← Skema database
        └── LAPORAN_ERROR.pdf          ← Laporan perbaikan error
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

## 📄 Lisensi

MIT License - Bebas digunakan untuk tugas kuliah / project pribadi.

---

**Dibuat untuk:** Tugas Mahasiswa NIM 2514101085 - Universitas Majalengka
