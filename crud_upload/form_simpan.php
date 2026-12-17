<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Siswa</title>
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
        <h1>Tambah Data Siswa</h1>
        <form method="post" action="proses_simpan.php" enctype="multipart/form-data">
            <table>
                <tr>
                    <td class="label-col"><label for="nis">NIS</label></td>
                    <td><input type="text" id="nis" name="nis" maxlength="11" required></td>
                </tr>
                <tr>
                    <td class="label-col"><label for="nama">Nama</label></td>
                    <td><input type="text" id="nama" name="nama" maxlength="50" required></td>
                </tr>
                <tr>
                    <td class="label-col">Jenis Kelamin</td>
                    <td>
                        <label><input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki</label>
                        <label><input type="radio" name="jenis_kelamin" value="Perempuan" required> Perempuan</label>
                    </td>
                </tr>
                <tr>
                    <td class="label-col"><label for="telp">Telepon</label></td>
                    <td><input type="text" id="telp" name="telp" maxlength="15" required></td>
                </tr>
                <tr>
                    <td class="label-col"><label for="alamat">Alamat</label></td>
                    <td><textarea id="alamat" name="alamat" required></textarea></td>
                </tr>
                <tr>
                    <td class="label-col"><label for="foto">Foto</label></td>
                    <td><input type="file" id="foto" name="foto" accept="image/*" required></td>
                </tr>
            </table>

            <hr class="divider">

            <div class="btn-group">
                <input type="submit" value="Simpan">
                <a href="index.php"><button type="button">Batal</button></a>
            </div>
        </form>
    </div>
</body>
</html>
