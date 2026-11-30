<?php
//NAMA      : ISTIQOMAH
//NIM       : 250102046
//KELAS     : TI-2B

require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data.php");
    exit;
}

$no_anggota_lama = $_POST['no_anggota_lama'] ?? '';
$no_anggota = trim($_POST['no_anggota'] ?? '');
$nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
$email = trim($_POST['email'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$jenis_anggota = trim($_POST['jenis_anggota'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');

$sql = "UPDATE anggota SET
        no_anggota = ?,
        nama_lengkap = ?,
        email = ?,
        no_hp = ?,
        jenis_anggota = ?,
        alamat = ?
        WHERE no_anggota = ?";

$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    die("Query gagal: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param(
    $stmt,
    "sssssss",
    $no_anggota,
    $nama_lengkap,
    $email,
    $no_hp,
    $jenis_anggota,
    $alamat,
    $no_anggota_lama
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);

    header("Location: data.php");
    exit;
} else {
    die("Gagal mengupdate data: " . mysqli_stmt_error($stmt));
}
?>