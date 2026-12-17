<?php
include "koneksi.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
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

if ($data) {
    $stmtDelete = mysqli_prepare($connect, "DELETE FROM siswa WHERE id = ?");
    mysqli_stmt_bind_param($stmtDelete, "i", $id);

    if (mysqli_stmt_execute($stmtDelete)) {
        mysqli_stmt_close($stmtDelete);
        $fotoPath = "images/" . $data['foto'];
        if (!empty($data['foto']) && is_file($fotoPath)) {
            unlink($fotoPath);
        }
        header("Location: index.php");
        exit;
    }

    mysqli_stmt_close($stmtDelete);
    echo "Data gagal dihapus. <a href='index.php'>Kembali</a>";
} else {
    header("Location: index.php");
}
?>
