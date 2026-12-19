<?php
$judul_halaman  = $judul_halaman ?? 'Beranda';
$halaman_aktif  = $halaman_aktif ?? 'beranda';
$banner_ringkas = $banner_ringkas ?? false;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul_halaman) ?> | Wisata Pangalengan</title>
    <meta name="description" content="Aplikasi pemesanan paket wisata Desa Wisata Pangalengan: lihat paket, isi form pemesanan, dan kelola pesanan.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
/* ========================================
   Wisata Pangalengan - Tugas Akhir Capstone
   ======================================== */

/* --- Reset & Base --- */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body {
    font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    line-height: 1.65;
    color: #1f2937;
    background: #f2f6fc;
    -webkit-font-smoothing: antialiased;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}
img { max-width: 100%; display: block; }
a { text-decoration: none; color: inherit; }
ul { list-style: none; }
input, button { font-family: inherit; font-size: 1rem; }
[hidden] { display: none !important; }

:root {
    --primary: #2563eb;
    --primary-dark: #1d4ed8;
    --primary-soft: #dbeafe;
    --secondary: #059669;
    --secondary-dark: #047857;
    --danger: #dc2626;
    --danger-dark: #b91c1c;
    --accent: #f59e0b;
    --dark: #111827;
    --gray: #64748b;
    --border: #e2e8f0;
    --bg: #f2f6fc;
    --white: #ffffff;
    --radius: 14px;
    --radius-sm: 9px;
    --shadow: 0 4px 14px rgba(15, 23, 42, .07);
    --shadow-md: 0 14px 30px rgba(15, 23, 42, .13);
    --transition: .25s ease;
}

.container { width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 1.25rem; }
.page { flex: 1; padding: 2rem 0 3.5rem; }

/* --- Banner / Header Halaman --- */
.banner {
    position: relative;
    min-height: 290px;
    display: flex;
    align-items: center;
    background: url('assets/img/hero.jpg') center 32% / cover no-repeat;
    color: #fff;
    overflow: hidden;
}
.banner::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(120deg, rgba(17, 44, 105, .9) 0%, rgba(29, 78, 216, .75) 48%, rgba(5, 150, 105, .58) 100%);
}
.banner-content { position: relative; z-index: 1; padding-top: 2.4rem; padding-bottom: 2.4rem; max-width: 780px; }
.banner-subtitle {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    font-size: .78rem;
    font-weight: 500;
    letter-spacing: .09em;
    text-transform: uppercase;
    background: rgba(255, 255, 255, .16);
    border: 1px solid rgba(255, 255, 255, .28);
    padding: .3rem .85rem;
    border-radius: 999px;
    margin-bottom: .85rem;
    backdrop-filter: blur(4px);
}
.banner h1 {
    font-size: clamp(1.75rem, 4vw, 2.65rem);
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: .55rem;
    text-shadow: 0 4px 18px rgba(0, 0, 0, .28);
}
.banner-text { font-size: .98rem; color: rgba(255, 255, 255, .92); max-width: 580px; }

/* Banner versi ringkas untuk sub-halaman */
.banner.banner-ringkas { min-height: 150px; }
.banner.banner-ringkas .banner-content { padding-top: 1.3rem; padding-bottom: 1.3rem; }
.banner.banner-ringkas .banner-subtitle { margin-bottom: .45rem; padding: .2rem .7rem; font-size: .7rem; }
.banner.banner-ringkas h1 { font-size: clamp(1.25rem, 3vw, 1.7rem); margin-bottom: 0; }
.banner.banner-ringkas .banner-text { display: none; }

/* --- Navbar / Menu Aplikasi --- */
.navbar {
    position: sticky;
    top: 0;
    z-index: 100;
    background: #dbeafe;
    border-bottom: 1px solid #bfdbfe;
    box-shadow: 0 2px 10px rgba(15, 23, 42, .07);
}
.nav-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .6rem 1.5rem;
    min-height: 62px;
    flex-wrap: wrap;
}
.nav-brand {
    display: inline-flex;
    align-items: center;
    gap: .55rem;
    font-size: 1.02rem;
    font-weight: 700;
    color: #1e3a8a;
    white-space: nowrap;
}
.nav-brand i {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    color: #fff;
    font-size: 1.05rem;
}
.nav-menu { display: flex; align-items: center; gap: .3rem; flex-wrap: wrap; }
.nav-link {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    padding: .48rem .95rem;
    border-radius: 999px;
    font-size: .88rem;
    font-weight: 500;
    color: #1e3a8a;
    transition: var(--transition);
    white-space: nowrap;
}
.nav-link:hover { background: rgba(255, 255, 255, .7); }
.nav-link.active {
    background: var(--primary);
    color: #fff;
    box-shadow: 0 4px 12px rgba(37, 99, 235, .32);
}

/* --- Judul Bagian --- */
.section-heading { margin-bottom: 1.35rem; }
.section-heading h2 {
    display: flex;
    align-items: center;
    gap: .55rem;
    font-size: 1.45rem;
    font-weight: 700;
    color: var(--dark);
    line-height: 1.3;
}
.section-heading h2 i { color: var(--primary); }
.section-heading p { color: var(--gray); font-size: .9rem; margin-top: .2rem; }

/* --- Beranda : Paket Wisata + Sidebar Video --- */
.home-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 320px;
    gap: 1.75rem;
    align-items: start;
}
.packages-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1.35rem;
}
.package-card {
    display: flex;
    flex-direction: column;
    background: var(--white);
    border: 1px solid rgba(226, 232, 240, .9);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: var(--transition);
}
.package-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-md); }
.package-img { aspect-ratio: 16 / 10; overflow: hidden; background: #e2e8f0; }
.package-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .45s ease; }
.package-card:hover .package-img img { transform: scale(1.06); }
.package-body {
    display: flex;
    flex-direction: column;
    gap: .55rem;
    flex: 1;
    padding: 1.1rem 1.15rem 1.2rem;
}
.package-body h3 { font-size: 1.05rem; font-weight: 700; color: var(--dark); line-height: 1.35; }
.package-body p { flex: 1; font-size: .86rem; color: var(--gray); }

/* Sidebar */
.sidebar {
    position: sticky;
    top: 80px;
    display: flex;
    flex-direction: column;
    gap: .9rem;
}
.sidebar-title {
    display: flex;
    align-items: center;
    gap: .45rem;
    font-size: 1.02rem;
    font-weight: 700;
    color: var(--dark);
}
.sidebar-title i { color: #dc2626; font-size: 1.15rem; }
.sidebar-videos { display: flex; flex-direction: column; gap: .95rem; }
.video-card {
    background: var(--white);
    border: 1px solid rgba(226, 232, 240, .9);
    border-radius: var(--radius);
    padding: .7rem;
    box-shadow: var(--shadow);
}
.video-card h3 {
    display: flex;
    align-items: center;
    gap: .35rem;
    font-size: .82rem;
    font-weight: 600;
    color: #334155;
    margin-bottom: .55rem;
    line-height: 1.4;
}
.video-card h3 i { color: #dc2626; font-size: .95rem; flex-shrink: 0; }
.video-frame {
    aspect-ratio: 16 / 9;
    border-radius: 10px;
    overflow: hidden;
    background: #0f172a;
}
.video-frame iframe { width: 100%; height: 100%; border: 0; display: block; }

/* --- Tombol --- */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: .45rem;
    padding: .68rem 1.15rem;
    border: none;
    border-radius: var(--radius-sm);
    font-size: .88rem;
    font-weight: 600;
    line-height: 1.3;
    cursor: pointer;
    transition: var(--transition);
    white-space: nowrap;
}
.btn:active { transform: translateY(1px); }
.btn-primary { background: var(--primary); color: #fff; }
.btn-primary:hover { background: var(--primary-dark); box-shadow: 0 8px 18px rgba(37, 99, 235, .28); transform: translateY(-1px); }
.btn-hitung { background: var(--secondary); color: #fff; }
.btn-hitung:hover { background: var(--secondary-dark); box-shadow: 0 8px 18px rgba(5, 150, 105, .26); transform: translateY(-1px); }
.btn-danger { background: var(--danger); color: #fff; }
.btn-danger:hover { background: var(--danger-dark); box-shadow: 0 8px 18px rgba(220, 38, 38, .25); transform: translateY(-1px); }
.btn-light { background: #e2e8f0; color: #334155; }
.btn-light:hover { background: #cbd5e1; }
.btn-sm { padding: .4rem .62rem; font-size: .74rem; border-radius: 8px; gap: .3rem; }
.btn-block { width: 100%; }

/* --- Kartu Umum --- */
.card {
    background: var(--white);
    border: 1px solid rgba(226, 232, 240, .9);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
}

/* --- Alert / Pesan --- */
.alert {
    display: flex;
    align-items: flex-start;
    gap: .6rem;
    padding: .85rem 1rem;
    border-radius: var(--radius-sm);
    border: 1px solid transparent;
    font-size: .86rem;
    line-height: 1.55;
    margin-bottom: 1.1rem;
}
.alert > i { font-size: 1.05rem; line-height: 1.45; flex-shrink: 0; }
.alert ul { list-style: disc; padding-left: 1.15rem; margin-top: .25rem; }
.alert ul li { margin-bottom: .1rem; }
.alert-success { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
.alert-danger { background: #fef2f2; border-color: #fecaca; color: #991b1b; }
.alert-info { background: #eff6ff; border-color: #bfdbfe; color: #1e40af; }

/* --- Form Pemesanan --- */
.form-card {
    max-width: 880px;
    margin: 0 auto;
    padding: 1.75rem 1.85rem 1.65rem;
}
.page-title { font-size: 1.4rem; font-weight: 700; color: var(--dark); line-height: 1.3; }
.page-subtitle { color: var(--gray); font-size: .88rem; margin: .2rem 0 1.25rem; }

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem 1.25rem;
}
.form-group { display: flex; flex-direction: column; gap: .35rem; }
.form-group.full { grid-column: 1 / -1; }
.form-group label { font-size: .86rem; font-weight: 600; color: #334155; }
.required { color: var(--danger); }
.form-group input[type="text"],
.form-group input[type="tel"],
.form-group input[type="date"],
.form-group input[type="number"] {
    width: 100%;
    padding: .68rem .9rem;
    color: #1e293b;
    background: #fff;
    border: 1.5px solid #cbd5e1;
    border-radius: var(--radius-sm);
    font-size: .9rem;
    transition: var(--transition);
}
.form-group input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .15);
}
.form-group input[readonly] {
    background: #f1f5f9;
    border-color: #cbd5e1;
    color: #0f172a;
    font-weight: 700;
    cursor: default;
}
.form-group input[readonly]:focus { border-color: #cbd5e1; box-shadow: none; }
.form-group input.total-input { color: var(--primary-dark); font-size: 1rem; }
.field-hint { font-size: .76rem; color: var(--gray); line-height: 1.45; }

.layanan-list {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: .7rem;
}
.layanan-item {
    display: flex;
    align-items: flex-start;
    gap: .55rem;
    padding: .8rem .85rem;
    background: #fff;
    border: 1.5px solid #cbd5e1;
    border-radius: var(--radius-sm);
    cursor: pointer;
    transition: var(--transition);
    user-select: none;
}
.layanan-item:hover { border-color: #93c5fd; background: #f8fbff; }
.layanan-item input {
    width: 17px;
    height: 17px;
    margin-top: .2rem;
    accent-color: var(--primary);
    cursor: pointer;
    flex-shrink: 0;
}
.layanan-item strong { display: block; font-size: .86rem; color: var(--dark); line-height: 1.35; }
.layanan-item span { display: block; font-size: .78rem; color: var(--gray); }
.layanan-item.is-checked {
    border-color: var(--primary);
    background: #eff6ff;
    box-shadow: 0 0 0 1px var(--primary) inset;
}

.form-actions {
    display: flex;
    flex-wrap: wrap;
    gap: .6rem;
    margin-top: 1.35rem;
    padding-top: 1.2rem;
    border-top: 1px solid var(--border);
}

/* Animasi saat tombol Hitung diklik */
@keyframes flashTotal {
    0% { box-shadow: 0 0 0 0 rgba(37, 99, 235, .45); border-color: var(--primary); }
    100% { box-shadow: 0 0 0 12px rgba(37, 99, 235, 0); }
}
.total-input.flash { animation: flashTotal .6s ease; }

/* --- Tabel Daftar Pesanan --- */
.table-card { padding: 1.5rem 1.5rem 1.35rem; }
.table-header {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: .75rem 1rem;
    margin-bottom: 1.05rem;
}
.table-header .page-subtitle { margin-bottom: 0; }
.table-wrapper {
    overflow-x: auto;
    border: 1px solid var(--border);
    border-radius: 12px;
    -webkit-overflow-scrolling: touch;
}
table {
    width: 100%;
    min-width: 900px;
    border-collapse: collapse;
    font-size: .8rem;
}
thead th {
    padding: .7rem .5rem;
    background: #eff6ff;
    color: #1e3a8a;
    border-bottom: 1px solid var(--border);
    font-size: .67rem;
    font-weight: 700;
    letter-spacing: .02em;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}
tbody td {
    padding: .62rem .5rem;
    border-bottom: 1px solid #f1f5f9;
    color: #334155;
    vertical-align: middle;
    white-space: nowrap;
}
tbody tr:nth-child(even) { background: #fafcff; }
tbody tr:hover { background: #f0f7ff; }
tbody tr:last-child td { border-bottom: none; }
td .nama-cell { color: var(--dark); font-weight: 600; }
td .tagihan-cell { color: var(--primary-dark); font-weight: 700; }
.empty-row { padding: 2.2rem 1rem !important; text-align: center; color: var(--gray) !important; white-space: normal !important; }
.actions { display: flex; align-items: center; gap: .35rem; }
.actions form { display: inline-flex; margin: 0; }

.badge-yn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 26px;
    height: 24px;
    padding: 0 .35rem;
    border-radius: 6px;
    font-size: .74rem;
    font-weight: 700;
    line-height: 1;
}
.badge-y { background: #dcfce7; color: #166534; }
.badge-n { background: #f1f5f9; color: #64748b; }
.table-note { margin-top: .7rem; font-size: .76rem; color: var(--gray); }

/* --- Footer --- */
.footer {
    margin-top: auto;
    padding: 1.9rem 0;
    background: #0f172a;
    color: rgba(255, 255, 255, .72);
    font-size: .84rem;
}
.footer-inner {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: .5rem 1.5rem;
}
.footer strong { color: #fff; }
.footer a { color: #93c5fd; }
.footer a:hover { color: #fff; }

/* --- Responsive --- */
@media (max-width: 980px) {
    .home-layout { grid-template-columns: 1fr; }
    .sidebar { position: static; }
    .sidebar-videos { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 760px) {
    .form-grid { grid-template-columns: 1fr; }
    .layanan-list { grid-template-columns: 1fr; }
    .form-card { padding: 1.25rem 1.1rem 1.15rem; }
    .table-card { padding: 1.1rem 1rem; }
}
@media (max-width: 640px) {
    .banner { min-height: 220px; }
    .banner-content { padding-top: 1.7rem; padding-bottom: 1.7rem; }
    .nav-container { justify-content: center; padding-top: .45rem; padding-bottom: .5rem; }
    .nav-brand { width: 100%; justify-content: center; }
    .nav-menu { justify-content: center; }
    .nav-link { padding: .42rem .7rem; font-size: .8rem; }
    .packages-grid { grid-template-columns: 1fr; }
    .sidebar-videos { grid-template-columns: 1fr; }
    .form-actions .btn { flex: 1 1 auto; }
    .page-title { font-size: 1.2rem; }
}
    </style>
</head>
<body>
    <!-- Header / Banner -->
    <header class="banner<?= $banner_ringkas ? ' banner-ringkas' : '' ?>">
        <div class="container banner-content">
            <p class="banner-subtitle"><i class="bi bi-geo-alt-fill"></i> Pangalengan, Jawa Barat</p>
            <h1>Selamat Datang di Wisata Pangalengan</h1>
            <p class="banner-text">Jelajahi keindahan alam Pangalengan, pilih paket wisata favoritmu, dan pesan perjalanan dengan mudah.</p>
        </div>
    </header>

    <!-- Menu Aplikasi -->
    <nav class="navbar" aria-label="Navigasi utama">
        <div class="container nav-container">
            <a href="index.php" class="nav-brand">
                <i class="bi bi-compass"></i> Wisata Pangalengan
            </a>
            <ul class="nav-menu">
                <li>
                    <a href="index.php" class="nav-link<?= $halaman_aktif === 'beranda' ? ' active' : '' ?>">
                        <i class="bi bi-house-door-fill"></i> Beranda
                    </a>
                </li>
                <li>
                    <a href="index.php#paket-wisata" class="nav-link<?= $halaman_aktif === 'paket' ? ' active' : '' ?>">
                        <i class="bi bi-map-fill"></i> Daftar Paket Wisata
                    </a>
                </li>
                <li>
                    <a href="daftar_pesanan.php" class="nav-link<?= $halaman_aktif === 'pesanan' ? ' active' : '' ?>">
                        <i class="bi bi-pencil-square"></i> Modifikasi Pesanan
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <main class="page">
        <div class="container">
