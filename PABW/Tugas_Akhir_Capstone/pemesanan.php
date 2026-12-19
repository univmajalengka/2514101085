<?php
require __DIR__ . '/fungsi.php';

$mode_edit = false;
$data = [
    'id'              => 0,
    'nama_pemesan'    => '',
    'no_hp'           => '',
    'tanggal_pesan'   => date('Y-m-d'),
    'jumlah_hari'     => '',
    'penginapan'      => 0,
    'transportasi'    => 0,
    'service_makanan' => 0,
    'jumlah_peserta'  => '',
    'harga_paket'     => 0,
    'total_tagihan'   => 0,
];

// Mode edit: ambil data pesanan berdasarkan ?id=
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id) {
    try {
        $stmt = mysqli_prepare($db, 'SELECT * FROM pemesanan WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $data  = mysqli_fetch_assoc($hasil);
        mysqli_free_result($hasil);
        mysqli_stmt_close($stmt);
    } catch (mysqli_sql_exception $e) {
        redirect('daftar_pesanan.php?status=gagal');
    }

    if (!$data) {
        redirect('daftar_pesanan.php?status=tidak_ditemukan');
    }

    $mode_edit = true;
}

// Info paket yang dipilih dari tombol "Daftar Paket" di beranda (opsional)
$paket_info = null;
$paket_id   = filter_input(INPUT_GET, 'paket', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($paket_id && !$mode_edit) {
    try {
        $stmt = mysqli_prepare($db, 'SELECT nama_paket, deskripsi FROM paket_wisata WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $paket_id);
        mysqli_stmt_execute($stmt);
        $hasil_paket = mysqli_stmt_get_result($stmt);
        $paket_info  = mysqli_fetch_assoc($hasil_paket);
        mysqli_free_result($hasil_paket);
        mysqli_stmt_close($stmt);
    } catch (mysqli_sql_exception $e) {
        $paket_info = null;
    }
}

$status = is_string($_GET['status'] ?? null) ? $_GET['status'] : '';

// Hitung ulang harga & total untuk ditampilkan di form
$harga_tampil = hitung_harga_paket(
    (int) $data['penginapan'] === 1,
    (int) $data['transportasi'] === 1,
    (int) $data['service_makanan'] === 1
);
$hari_tampil    = max(1, (int) $data['jumlah_hari']);
$peserta_tampil = max(1, (int) $data['jumlah_peserta']);
$total_tampil   = ((int) $data['jumlah_hari'] > 0 && (int) $data['jumlah_peserta'] > 0)
    ? hitung_total_tagihan($harga_tampil, $hari_tampil, $peserta_tampil)
    : 0;

$judul_halaman  = $mode_edit ? 'Edit Pemesanan Paket Wisata' : 'Form Pemesanan Paket Wisata';
$halaman_aktif  = 'paket';
$banner_ringkas = true;
require __DIR__ . '/partials/header.php';
?>
<div class="form-card card">
    <h2 class="page-title">
        <?= $mode_edit ? 'Edit Pemesanan Paket Wisata' : 'Form Pemesanan Paket Wisata' ?>
    </h2>
    <p class="page-subtitle">
        <?= $mode_edit
            ? 'Ubah data pesanan di bawah ini, lalu klik Simpan untuk memperbarui.'
            : 'Lengkapi data pemesanan di bawah ini, lalu klik Simpan.' ?>
    </p>

    <?php if ($status === 'gagal'): ?>
        <div class="alert alert-danger" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                <strong>Data form pemesanan belum terisi lengkap.</strong>
                Pastikan semua kolom wajib diisi, nomor HP valid, dan minimal satu layanan paket perjalanan dipilih.
            </div>
        </div>
    <?php endif; ?>

    <?php if ($paket_info): ?>
        <div class="alert alert-info">
            <i class="bi bi-map-fill"></i>
            <div>
                Paket yang dipilih: <strong><?= e($paket_info['nama_paket']) ?></strong>.
                Harga paket perjalanan dihitung dari layanan yang kamu centang di bawah.
            </div>
        </div>
    <?php endif; ?>

    <div class="alert alert-danger" id="formAlert" role="alert" hidden>
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            <strong>Data form pemesanan belum terisi lengkap.</strong>
            <ul id="formAlertList"></ul>
        </div>
    </div>

    <form action="proses_pemesanan.php" method="POST" id="formPemesanan" novalidate>
        <?php if ($mode_edit): ?>
            <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">
        <?php endif; ?>

        <div class="form-grid">
            <div class="form-group">
                <label for="nama_pemesan">Nama Pemesan <span class="required">*</span></label>
                <input type="text" id="nama_pemesan" name="nama_pemesan" maxlength="100"
                       placeholder="contoh: Muhaemin" value="<?= e($data['nama_pemesan']) ?>" required>
            </div>

            <div class="form-group">
                <label for="no_hp">Nomor HP/Telp <span class="required">*</span></label>
                <input type="tel" id="no_hp" name="no_hp" maxlength="20"
                       placeholder="contoh: 081234567890" value="<?= e($data['no_hp']) ?>" required>
            </div>

            <div class="form-group">
                <label for="tanggal_pesan">Tanggal Pesan <span class="required">*</span></label>
                <input type="date" id="tanggal_pesan" name="tanggal_pesan"
                       value="<?= e($data['tanggal_pesan']) ?>" required>
            </div>

            <div class="form-group">
                <label for="jumlah_hari">Waktu Pelaksanaan Perjalanan (Hari) <span class="required">*</span></label>
                <input type="number" id="jumlah_hari" name="jumlah_hari" min="1" max="365" step="1"
                       placeholder="contoh: 2" value="<?= e($data['jumlah_hari']) ?>" required>
            </div>

            <div class="form-group full">
                <label>Pelayanan Paket Perjalanan <span class="required">*</span></label>
                <div class="layanan-list" id="layananList">
                    <label class="layanan-item">
                        <input type="checkbox" name="penginapan" value="1"
                            <?= (int) $data['penginapan'] === 1 ? 'checked' : '' ?>>
                        <span>
                            <strong>Penginapan</strong>
                            <span>Rp 1.000.000</span>
                        </span>
                    </label>
                    <label class="layanan-item">
                        <input type="checkbox" name="transportasi" value="1"
                            <?= (int) $data['transportasi'] === 1 ? 'checked' : '' ?>>
                        <span>
                            <strong>Transportasi</strong>
                            <span>Rp 1.200.000</span>
                        </span>
                    </label>
                    <label class="layanan-item">
                        <input type="checkbox" name="service_makanan" value="1"
                            <?= (int) $data['service_makanan'] === 1 ? 'checked' : '' ?>>
                        <span>
                            <strong>Servis/Makanan</strong>
                            <span>Rp 500.000</span>
                        </span>
                    </label>
                </div>
                <small class="field-hint">Centang minimal satu layanan. Harga Paket Perjalanan = total layanan yang dipilih.</small>
            </div>

            <div class="form-group">
                <label for="jumlah_peserta">Jumlah Peserta <span class="required">*</span></label>
                <input type="number" id="jumlah_peserta" name="jumlah_peserta" min="1" max="1000" step="1"
                       placeholder="contoh: 2" value="<?= e($data['jumlah_peserta']) ?>" required>
            </div>

            <div class="form-group">
                <label for="harga_paket">Harga Paket Perjalanan</label>
                <input type="text" id="harga_paket" value="<?= e(rupiah($harga_tampil)) ?>" readonly tabindex="-1">
            </div>

            <div class="form-group full">
                <label for="total_tagihan">Jumlah Tagihan</label>
                <input type="text" id="total_tagihan" class="total-input" value="<?= e(rupiah($total_tampil)) ?>" readonly tabindex="-1">
                <small class="field-hint">Jumlah Tagihan = Waktu Pelaksanaan (hari) &times; Jumlah Peserta &times; Harga Paket Perjalanan.</small>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save-fill"></i> Simpan
            </button>
            <?php if (!$mode_edit): ?>
                <button type="button" class="btn btn-hitung" id="btnHitung">
                    <i class="bi bi-calculator-fill"></i> Hitung
                </button>
            <?php endif; ?>
            <button type="reset" class="btn btn-danger">
                <i class="bi bi-arrow-counterclockwise"></i> Reset
            </button>
            <a href="daftar_pesanan.php" class="btn btn-light">
                <i class="bi bi-list-ul"></i> Lihat Daftar Pesanan
            </a>
        </div>
    </form>
</div>

<script>
// ========================================
// Form Pemesanan - Hitung Otomatis & Validasi
// ========================================
(function () {
    'use strict';

    var TARIF = {
        penginapan: 1000000,
        transportasi: 1200000,
        service_makanan: 500000
    };

    var form = document.getElementById('formPemesanan');
    if (!form) return;

    var elHari    = document.getElementById('jumlah_hari');
    var elPeserta = document.getElementById('jumlah_peserta');
    var elHarga   = document.getElementById('harga_paket');
    var elTotal   = document.getElementById('total_tagihan');
    var checkboxes = Array.prototype.slice.call(
        form.querySelectorAll('input[type="checkbox"][name]')
    );
    var btnHitung  = document.getElementById('btnHitung');
    var alertBox   = document.getElementById('formAlert');
    var alertList  = document.getElementById('formAlertList');

    function formatRupiah(angka) {
        var n = Math.max(0, Math.round(angka || 0));
        return 'Rp ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function angkaPositif(el) {
        var n = parseInt(el.value, 10);
        return (!isNaN(n) && n > 0) ? n : 0;
    }

    function tandaiLayanan() {
        checkboxes.forEach(function (cb) {
            var item = cb.closest('.layanan-item');
            if (item) item.classList.toggle('is-checked', cb.checked);
        });
    }

    function hitung() {
        tandaiLayanan();

        var harga = 0;
        checkboxes.forEach(function (cb) {
            if (cb.checked) harga += (TARIF[cb.name] || 0);
        });

        var hari    = angkaPositif(elHari);
        var peserta = angkaPositif(elPeserta);
        var total   = harga * hari * peserta;

        elHarga.value = formatRupiah(harga);
        elTotal.value = formatRupiah(total);
    }

    function tampilkanError(daftarPesan) {
        if (!alertBox || !alertList) return;
        alertList.innerHTML = '';
        daftarPesan.forEach(function (teks) {
            var li = document.createElement('li');
            li.textContent = teks;
            alertList.appendChild(li);
        });
        alertBox.hidden = false;
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function sembunyikanError() {
        if (alertBox) alertBox.hidden = true;
    }

    form.addEventListener('input', function () {
        hitung();
        sembunyikanError();
    });
    form.addEventListener('change', function () {
        hitung();
    });

    if (btnHitung) {
        btnHitung.addEventListener('click', function () {
            hitung();
            elTotal.classList.remove('flash');
            void elTotal.offsetWidth; // picu ulang animasi
            elTotal.classList.add('flash');
        });
    }

    form.addEventListener('reset', function () {
        window.setTimeout(function () {
            hitung();
            sembunyikanError();
        }, 0);
    });

    form.addEventListener('submit', function (event) {
        var errors = [];

        var nama    = form.querySelector('[name="nama_pemesan"]').value.trim();
        var hp      = form.querySelector('[name="no_hp"]').value.trim();
        var tanggal = form.querySelector('[name="tanggal_pesan"]').value.trim();
        var hari    = angkaPositif(elHari);
        var peserta = angkaPositif(elPeserta);
        var layananDipilih = checkboxes.some(function (cb) { return cb.checked; });

        if (!nama) {
            errors.push('Nama pemesan wajib diisi.');
        }
        if (!hp) {
            errors.push('Nomor HP/Telp wajib diisi.');
        } else if (!/^[0-9+\-\s]{8,20}$/.test(hp)) {
            errors.push('Nomor HP/Telp harus 8-20 digit angka (boleh memakai + atau -).');
        }
        if (!tanggal) {
            errors.push('Tanggal pesan wajib diisi.');
        }
        if (!hari) {
            errors.push('Waktu pelaksanaan perjalanan wajib diisi (minimal 1 hari).');
        }
        if (!layananDipilih) {
            errors.push('Pilih minimal satu layanan paket perjalanan.');
        }
        if (!peserta) {
            errors.push('Jumlah peserta wajib diisi (minimal 1 orang).');
        }

        if (errors.length > 0) {
            event.preventDefault();
            hitung();
            tampilkanError(errors);
            return;
        }

        hitung();
    });

    hitung();
})();
</script>
<?php require __DIR__ . '/partials/footer.php'; ?>
