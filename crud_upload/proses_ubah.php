<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id            = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$nis           = trim($_POST['nis'] ?? '');
$nama          = trim($_POST['nama'] ?? '');
$jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
$telp          = trim($_POST['telp'] ?? '');
$alamat        = trim($_POST['alamat'] ?? '');

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmtSelect = mysqli_prepare($connect, "SELECT foto FROM siswa WHERE id = ?");
mysqli_stmt_bind_param($stmtSelect, "i", $id);
mysqli_stmt_execute($stmtSelect);
$res  = mysqli_stmt_get_result($stmtSelect);
$data = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmtSelect);

if (!$data) {
    header("Location: index.php");
    exit;
}

$hasNewPhoto = isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK && !empty($_FILES['foto']['name']);

if ($hasNewPhoto) {
    $foto    = $_FILES['foto']['name'];
    $tmp     = $_FILES['foto']['tmp_name'];
    $ext     = strtolower(pathinfo($foto, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($ext, $allowed, true)) {
        echo "Maaf, format file harus JPG, JPEG, PNG, GIF, atau WEBP.<br><a href='form_ubah.php?id=" . $id . "'>Kembali Ke Form</a>";
        exit;
    }

    if (!is_dir("images")) {
        mkdir("images", 0755, true);
    }

    $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($foto));
    $fotobaru = date('dmYHis') . '_' . $safeName;
    $path     = "images/" . $fotobaru;

    if (move_uploaded_file($tmp, $path)) {
        $stmtUpdate = mysqli_prepare(
            $connect,
            "UPDATE siswa SET nis = ?, nama = ?, jenis_kelamin = ?, telp = ?, alamat = ?, foto = ? WHERE id = ?"
        );
        mysqli_stmt_bind_param($stmtUpdate, "ssssssi", $nis, $nama, $jenis_kelamin, $telp, $alamat, $fotobaru, $id);

        if (mysqli_stmt_execute($stmtUpdate)) {
            mysqli_stmt_close($stmtUpdate);
            $oldPath = "images/" . $data['foto'];
            if (!empty($data['foto']) && is_file($oldPath)) {
                unlink($oldPath);
            }
            header("Location: index.php");
            exit;
        }

        mysqli_stmt_close($stmtUpdate);
        if (is_file($path)) {
            unlink($path);
        }
        echo "Maaf, terjadi kesalahan saat mencoba untuk menyimpan data ke database.<br><a href='form_ubah.php?id=" . $id . "'>Kembali Ke Form</a>";
    } else {
        echo "Maaf, gambar gagal untuk diupload.<br><a href='form_ubah.php?id=" . $id . "'>Kembali Ke Form</a>";
    }
} else {
    $stmtUpdate = mysqli_prepare(
        $connect,
        "UPDATE siswa SET nis = ?, nama = ?, jenis_kelamin = ?, telp = ?, alamat = ? WHERE id = ?"
    );
    mysqli_stmt_bind_param($stmtUpdate, "sssssi", $nis, $nama, $jenis_kelamin, $telp, $alamat, $id);

    if (mysqli_stmt_execute($stmtUpdate)) {
        mysqli_stmt_close($stmtUpdate);
        header("Location: index.php");
        exit;
    }

    mysqli_stmt_close($stmtUpdate);
    echo "Maaf, terjadi kesalahan saat mencoba untuk menyimpan data ke database.<br><a href='form_ubah.php?id=" . $id . "'>Kembali Ke Form</a>";
}
?>
