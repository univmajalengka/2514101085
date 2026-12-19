# Tugas Akhir Capstone PABW - Aplikasi Pemesanan Paket Wisata "Wisata Pangalengan"

Aplikasi web **pemesanan paket wisata Desa Wisata Pangalengan** berbasis **PHP dan MySQL/MariaDB**. Pengunjung dapat melihat daftar paket wisata, mengisi form pemesanan dengan perhitungan harga otomatis, lalu mengelola pesanan (edit dan hapus) melalui halaman daftar pesanan.

---

## ✨ Fitur

### Beranda (`index.php`)
- Banner/header dengan foto latar dan judul sambutan.
- Menu navigasi: **Beranda**, **Daftar Paket Wisata**, dan **Modifikasi Pesanan**.
- Grid **Daftar Paket Wisata** yang diambil dari database (`paket_wisata`) berisi gambar, nama, deskripsi, dan tombol **Daftar Paket** menuju form pemesanan (`pemesanan.php?paket=ID`).
- Sidebar kanan berisi **2 video promosi YouTube** dari database (`video_promosi`).

### Form Pemesanan (`pemesanan.php`)
- Field: Nama Pemesan, Nomor HP/Telp, Tanggal Pesan, Waktu Pelaksanaan Perjalanan (jumlah hari), checkbox layanan **Penginapan** (Rp 1.000.000), **Transportasi** (Rp 1.200.000), **Servis/Makanan** (Rp 500.000), Jumlah Peserta, Harga Paket Perjalanan (readonly), dan Jumlah Tagihan (readonly).
- Tombol **Simpan**, **Hitung**, dan **Reset**.
- Perhitungan otomatis di JavaScript saat input berubah atau tombol Hitung diklik, dan dihitung ulang di server saat disimpan.
- **Validasi**: semua field wajib terisi, minimal satu layanan dipilih, jumlah hari dan peserta minimal 1, format nomor HP dan tanggal valid. Jika tidak lengkap, tampil pesan **"Data form pemesanan belum terisi lengkap"**.
- Mode edit melalui `pemesanan.php?id=ID` (form terisi data lama, tombol menjadi Simpan/Reset).

### Proses Simpan (`proses_pemesanan.php`)
- Hanya menerima `POST`.
- Validasi ulang di server, lalu hitung `harga_paket` dan `total_tagihan`.
- Menggunakan **prepared statement** (`INSERT` untuk pesanan baru, `UPDATE` untuk edit).

### Daftar Pesanan (`daftar_pesanan.php`)
- Tabel pesanan berisi kolom: **Nama, Phone, Jumlah Peserta, Jumlah Hari, Akomodasi, Transportasi, Service/Makanan, Harga Paket, Total Tagihan, Aksi**.
- Kolom layanan ditampilkan sebagai badge **Y** (dipilih) / **N** (tidak dipilih).
- Tombol **Edit** (menuju form edit) dan **Hapus** (dengan konfirmasi `confirm("Anda yakin akan hapus?")`).

### Hapus Pesanan (`hapus_pesanan.php`)
- Hanya menerima `POST`.
- Menghapus data berdasarkan `id` menggunakan **prepared statement**, lalu kembali ke daftar pesanan dengan pesan status.

### Keamanan
- Semua query memakai **prepared statement** (`mysqli_prepare` + `bind_param`).
- Output di-escape dengan `htmlspecialchars` melalui fungsi `e()`.
- Aksi simpan/hapus menolak akses `GET`.

---

## 🧮 Aturan Perhitungan

| Layanan | Tarif |
|---|---|
| Penginapan | Rp 1.000.000 |
| Transportasi | Rp 1.200.000 |
| Servis/Makanan | Rp 500.000 |

- **Harga Paket Perjalanan** = total tarif layanan yang dipilih.
- **Jumlah Tagihan** = `Jumlah Hari × Jumlah Peserta × Harga Paket Perjalanan`.

Contoh: 2 hari, 2 peserta, layanan Penginapan + Transportasi
→ Harga Paket = Rp 2.200.000, Jumlah Tagihan = 2 × 2 × Rp 2.200.000 = **Rp 8.800.000**.

> Catatan: slide contoh pada PPT menuliskan hasil `4.800.000` (salah hitung). Aplikasi mengikuti rumus yang benar, yaitu `8.800.000`.

Tarif tersimpan sebagai konstanta di `koneksi.php` (`TARIF_PENGINAPAN`, `TARIF_TRANSPORTASI`, `TARIF_SERVICE_MAKANAN`) dan disamakan di JavaScript pada `pemesanan.php` (`TARIF`).

---

## 📁 Struktur Folder

```
Tugas_Akhir_Capstone/
├── index.php              ← Beranda: daftar paket wisata + sidebar video
├── pemesanan.php          ← Form pemesanan (tambah & mode edit via ?id=)
├── proses_pemesanan.php   ← Proses simpan/edit (INSERT/UPDATE)
├── daftar_pesanan.php     ← Tabel daftar pesanan
├── hapus_pesanan.php      ← Proses hapus pesanan
├── koneksi.php            ← Koneksi database + konstanta tarif
├── fungsi.php             ← Fungsi bantuan (rupiah, hitung, escape, dll.)
├── database.sql           ← Skema database + data awal
├── partials/
│   ├── header.php         ← <head>, CSS, banner, navbar
│   └── footer.php         ← Penutup halaman + footer
└── assets/
    └── img/               ← Gambar paket wisata & banner
```

---

## 🗄️ Skema Database (`wisata_pangalengan`)

| Tabel | Keterangan | Kolom |
|---|---|---|
| `paket_wisata` | Daftar paket wisata di beranda | `id`, `nama_paket`, `deskripsi`, `gambar` |
| `video_promosi` | Video YouTube sidebar beranda | `id`, `judul`, `youtube_id` |
| `pemesanan` | Data pemesanan paket wisata | `id`, `nama_pemesan`, `no_hp`, `tanggal_pesan`, `jumlah_hari`, `penginapan`, `transportasi`, `service_makanan`, `jumlah_peserta`, `harga_paket`, `total_tagihan`, `dibuat_pada` |

Data awal yang disertakan:
- 4 paket wisata
- 2 video promosi (Situ Cileunca & Wayang Windu Panenjoan)
- 2 contoh pemesanan (LSP Informatika & Muhaemin)

---

## 🚀 Cara Menjalankan

### 1. Jalankan MySQL
Jalankan MySQL/MariaDB (misalnya melalui **Laragon** → Start All).

### 2. Import database
Pilih salah satu cara:

- **Terminal / CMD** (dari folder proyek ini):
  ```bash
  mysql -u root < database.sql
  ```
  Contoh Laragon:
  ```powershell
  Get-Content database.sql -Raw | C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysql.exe -u root
  ```
- **HeidiSQL / phpMyAdmin**: buat/import file `database.sql` (database `wisata_pangalengan` akan dibuat otomatis).

> ⚠️ `database.sql` menghapus dan membuat ulang tabel `pemesanan`, `video_promosi`, dan `paket_wisata`. Jangan import ulang jika sudah ada data penting yang ingin dipertahankan.

### 3. Sesuaikan koneksi (jika perlu)
Buka `koneksi.php` dan sesuaikan bila user/password database berbeda:

```php
$server        = 'localhost';
$user          = 'root';
$password      = '';
$nama_database = 'wisata_pangalengan';
```

### 4. Akses aplikasi
- **Laragon**: letakkan folder ini di `C:\laragon\www\Tugas_Akhir_Capstone` (atau buat junction `C:\laragon\www\tugas_akhir_capstone` yang mengarah ke folder ini), lalu buka:
  ```
  http://localhost/tugas_akhir_capstone/
  ```
- **Server bawaan PHP** (tanpa Apache):
  ```bash
  php -S 127.0.0.1:8080 -t .
  ```
  lalu buka `http://127.0.0.1:8080/index.php`.

---

## 🎬 Mengubah Video Promosi
Edit data pada tabel `video_promosi` (lewat HeidiSQL/phpMyAdmin) atau ubah bagian `INSERT INTO video_promosi` di `database.sql`:

```sql
INSERT INTO `video_promosi` (`judul`, `youtube_id`) VALUES
('Judul Video', 'ID_VIDEO_YOUTUBE');
```
`youtube_id` adalah kode di belakang `https://www.youtube.com/watch?v=` (contoh: `jIFmkHSdPtI`).

## 🖼️ Mengubah Paket Wisata
Tambah/ubah paket dilakukan melalui tabel `paket_wisata` (`nama_paket`, `deskripsi`, `gambar`). Simpan gambar di `assets/img/` lalu isi kolom `gambar` dengan path relatifnya, misalnya `assets/img/package-1.jpg`.

---

## 🛠️ Teknologi
- PHP 8+ (mysqli, prepared statements)
- MySQL 8.0 / MariaDB
- HTML5, CSS3, Vanilla JavaScript
- Google Fonts: Poppins, Bootstrap Icons (CDN)
- Responsif untuk desktop, tablet, dan mobile

## 📄 Lisensi
MIT License - Bebas digunakan untuk keperluan tugas kuliah / project pribadi.
