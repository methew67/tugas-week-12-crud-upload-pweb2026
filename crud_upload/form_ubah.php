<?php
include "koneksi.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($connect, "SELECT * FROM siswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data   = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data Siswa</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            margin: 24px;
            color: #111;
        }
        .form-container {
            max-width: 520px;
            border-top: 2px solid #222;
            padding-top: 8px;
        }
        h1 {
            font-size: 28px;
            margin: 0 0 18px 0;
        }
        table {
            border-collapse: collapse;
        }
        td {
            padding: 8px 12px 8px 0;
            vertical-align: top;
        }
        td.label-col {
            width: 140px;
        }
        input[type="text"],
        textarea {
            width: 220px;
            padding: 4px 6px;
            font-family: Arial, sans-serif;
            font-size: 13px;
            border: 1px solid #999;
        }
        textarea {
            height: 48px;
            resize: vertical;
        }
        .preview-foto {
            width: 90px;
            height: 120px;
            object-fit: cover;
            border: 1px solid #ccc;
            display: block;
            margin-bottom: 6px;
        }
        .hint {
            font-size: 12px;
            color: #555;
            margin-top: 4px;
        }
        .divider {
            border: 0;
            border-top: 1px solid #ccc;
            margin: 16px 0 10px 0;
        }
        .btn-group input,
        .btn-group a button {
            padding: 4px 10px;
            font-size: 13px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Ubah Data Siswa</h1>
        <form method="post" action="proses_ubah.php?id=<?= (int) $data['id'] ?>" enctype="multipart/form-data">
            <table>
                <tr>
                    <td class="label-col"><label for="nis">NIS</label></td>
                    <td><input type="text" id="nis" name="nis" maxlength="11" value="<?= htmlspecialchars($data['nis'], ENT_QUOTES, 'UTF-8') ?>" required></td>
                </tr>
                <tr>
                    <td class="label-col"><label for="nama">Nama</label></td>
                    <td><input type="text" id="nama" name="nama" maxlength="50" value="<?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8') ?>" required></td>
                </tr>
                <tr>
                    <td class="label-col">Jenis Kelamin</td>
                    <td>
                        <label>
                            <input type="radio" name="jenis_kelamin" value="Laki-laki" <?= $data['jenis_kelamin'] === 'Laki-laki' ? 'checked' : '' ?> required> Laki-laki
                        </label>
                        <label>
                            <input type="radio" name="jenis_kelamin" value="Perempuan" <?= $data['jenis_kelamin'] === 'Perempuan' ? 'checked' : '' ?> required> Perempuan
                        </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-col"><label for="telp">Telepon</label></td>
                    <td><input type="text" id="telp" name="telp" maxlength="15" value="<?= htmlspecialchars($data['telp'], ENT_QUOTES, 'UTF-8') ?>" required></td>
                </tr>
                <tr>
                    <td class="label-col"><label for="alamat">Alamat</label></td>
                    <td><textarea id="alamat" name="alamat" required><?= htmlspecialchars($data['alamat'], ENT_QUOTES, 'UTF-8') ?></textarea></td>
                </tr>
                <tr>
                    <td class="label-col"><label for="foto">Foto</label></td>
                    <td>
                        <img class="preview-foto"
                             src="images/<?= htmlspecialchars($data['foto'], ENT_QUOTES, 'UTF-8') ?>"
                             alt="Foto <?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="file" id="foto" name="foto" accept="image/*">
                        <div class="hint">Kosongkan jika tidak ingin mengubah foto.</div>
                    </td>
                </tr>
            </table>

            <hr class="divider">

            <div class="btn-group">
                <input type="submit" value="Ubah">
                <a href="index.php"><button type="button">Batal</button></a>
            </div>
        </form>
    </div>
</body>
</html>
