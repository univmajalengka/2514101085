<?php

require __DIR__ . '/koneksi.php';

$status = is_string($_GET['status'] ?? null) ? $_GET['status'] : '';

try {
    $query = mysqli_query($db, 'SELECT id, nama, alamat, jenis_kelamin, agama, sekolah_asal FROM calon_siswa ORDER BY id ASC');
    $siswa = mysqli_fetch_all($query, MYSQLI_ASSOC);
} catch (mysqli_sql_exception $e) {
    die('Gagal mengambil data calon siswa: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Calon Siswa Baru | SMK Coding</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 32px 16px;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f0f4ff;
            color: #333;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 28px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        .header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }
        h1 {
            margin: 0;
            font-size: 24px;
            color: #2d3a8c;
        }
        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 8px;
            background: #667eea;
            color: #fff;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s;
        }
        .btn:hover { background: #5568d3; }
        .alert {
            margin-bottom: 16px;
            padding: 12px 16px;
            border-radius: 8px;
            font-weight: 600;
        }
        .alert-sukses {
            background: #e6fffa;
            border: 1px solid #38b2ac;
            color: #234e52;
        }
        .alert-gagal {
            background: #fff5f5;
            border: 1px solid #e53e3e;
            color: #742a2a;
        }
        .table-wrap { overflow-x: auto; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th, td {
            padding: 12px 10px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #f7f9ff;
            color: #2d3a8c;
            white-space: nowrap;
        }
        tbody tr:hover { background: #f9fbff; }
        .empty {
            padding: 24px;
            text-align: center;
            color: #718096;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Daftar Calon Siswa Baru</h1>
            <a class="btn" href="form-daftar.php">+ Daftar Siswa Baru</a>
        </div>

        <?php if ($status === 'sukses'): ?>
            <div class="alert alert-sukses">Data siswa berhasil disimpan.</div>
        <?php elseif ($status === 'gagal'): ?>
            <div class="alert alert-gagal">Data siswa gagal disimpan. Periksa kembali isian formulir.</div>
        <?php endif; ?>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Jenis Kelamin</th>
                        <th>Agama</th>
                        <th>Sekolah Asal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($siswa) === 0): ?>
                        <tr>
                            <td class="empty" colspan="6">Belum ada data pendaftar.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($siswa as $index => $row): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['alamat'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['jenis_kelamin'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['agama'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['sekolah_asal'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
