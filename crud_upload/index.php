<?php
include "koneksi.php";

$query = "SELECT * FROM siswa ORDER BY id DESC";
$sql   = mysqli_query($connect, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            margin: 24px;
            color: #111;
        }
        h1 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .actions-top {
            margin-bottom: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px 10px;
            vertical-align: middle;
        }
        th {
            background-color: #f4f4f4;
            text-align: center;
        }
        td.foto-cell {
            text-align: center;
            width: 110px;
        }
        td.foto-cell img {
            width: 90px;
            height: 120px;
            object-fit: cover;
            border: 1px solid #ccc;
            display: block;
            margin: 0 auto;
        }
        td.aksi-cell {
            text-align: center;
            white-space: nowrap;
        }
        .empty-row {
            text-align: center;
            padding: 20px;
            color: #666;
        }
    </style>
</head>
<body>
    <h1>Data Siswa</h1>
    <div class="actions-top">
        <a href="form_simpan.php">Tambah Data</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Foto</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Telepon</th>
                <th>Alamat</th>
                <th colspan="2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($sql && mysqli_num_rows($sql) > 0): ?>
                <?php while ($data = mysqli_fetch_assoc($sql)): ?>
                    <tr>
                        <td class="foto-cell">
                            <img src="images/<?= htmlspecialchars($data['foto'], ENT_QUOTES, 'UTF-8') ?>"
                                 alt="Foto <?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8') ?>">
                        </td>
                        <td><?= htmlspecialchars($data['nis'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($data['jenis_kelamin'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($data['telp'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= nl2br(htmlspecialchars($data['alamat'], ENT_QUOTES, 'UTF-8')) ?></td>
                        <td class="aksi-cell">
                            <a href="form_ubah.php?id=<?= (int) $data['id'] ?>">Ubah</a>
                        </td>
                        <td class="aksi-cell">
                            <a href="proses_hapus.php?id=<?= (int) $data['id'] ?>"
                               onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="empty-row">Belum ada data siswa.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
