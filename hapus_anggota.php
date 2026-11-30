<?php
//NAMA      : ISTIQOMAH
//NIM       : 250102046
//KELAS     : TI-2B

require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: data.php");
    exit;
}

$no_anggota = $_POST['no_anggota'];
if (!isset($no_anggota) || !ctype_digit((string) $no_anggota)) {
    die("No anggota tidak valid.");
}

$query = "DELETE FROM anggota WHERE no_anggota = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $no_anggota);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: data.php");
    exit;
} else {
    die ("Gagal mengahpus data: " . mysqli_stmt_error($stmt));
}

?>