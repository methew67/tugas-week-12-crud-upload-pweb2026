<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$nis           = trim($_POST['nis'] ?? '');
$nama          = trim($_POST['nama'] ?? '');
$jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
$telp          = trim($_POST['telp'] ?? '');
$alamat        = trim($_POST['alamat'] ?? '');

if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
    echo "Maaf, pas foto wajib diupload.<br><a href='form_simpan.php'>Kembali Ke Form</a>";
    exit;
}

$foto      = $_FILES['foto']['name'];
$tmp       = $_FILES['foto']['tmp_name'];
$ext       = strtolower(pathinfo($foto, PATHINFO_EXTENSION));
$allowed   = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

if (!in_array($ext, $allowed, true)) {
    echo "Maaf, format file harus JPG, JPEG, PNG, GIF, atau WEBP.<br><a href='form_simpan.php'>Kembali Ke Form</a>";
    exit;
}

if (!is_dir("images")) {
    mkdir("images", 0755, true);
}

$safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($foto));
$fotobaru = date('dmYHis') . '_' . $safeName;
$path     = "images/" . $fotobaru;

if (move_uploaded_file($tmp, $path)) {
    $stmt = mysqli_prepare(
        $connect,
        "INSERT INTO siswa (nis, nama, jenis_kelamin, telp, alamat, foto) VALUES (?, ?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "ssssss", $nis, $nama, $jenis_kelamin, $telp, $alamat, $fotobaru);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: index.php");
        exit;
    }

    mysqli_stmt_close($stmt);
    if (is_file($path)) {
        unlink($path);
    }
    echo "Maaf, terjadi kesalahan saat mencoba untuk menyimpan data ke database.<br><a href='form_simpan.php'>Kembali Ke Form</a>";
} else {
    echo "Maaf, gambar gagal untuk diupload.<br><a href='form_simpan.php'>Kembali Ke Form</a>";
}
?>
