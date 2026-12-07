<?php
//NAMA      : ISTIQOMAH
//NIM       : 250102046
//KELAS     : TI-2B

require_once "koneksi.php";
require_once "auth.php";

$no_anggota = $_GET['no_anggota'] ?? '';

$sql = "SELECT * FROM anggota WHERE no_anggota = ?";
$stmt = mysqli_prepare($koneksi, $sql);

mysqli_stmt_bind_param($stmt, "s", $no_anggota);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die("Data anggota tidak ditemukan.");
}

$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Anggota</title>
</head>
<body>

<h2>Edit Data Anggota</h2>

<form action="proses_update.php" method="POST">

    <input type="hidden" name="no_anggota_lama"
           value="<?= htmlspecialchars($data['no_anggota']); ?>">

    <label>No Anggota</label><br>
    <input type="text" name="no_anggota"
           value="<?= htmlspecialchars($data['no_anggota']); ?>" required>
    <br><br>

    <label>Nama Lengkap</label><br>
    <input type="text" name="nama_lengkap"
           value="<?= htmlspecialchars($data['nama_lengkap']); ?>" required>
    <br><br>

    <label>Email</label><br>
    <input type="email" name="email"
           value="<?= htmlspecialchars($data['email']); ?>" required>
    <br><br>

    <label>No HP</label><br>
    <input type="text" name="no_hp"
           value="<?= htmlspecialchars($data['no_hp']); ?>" required>
    <br><br>

    <label>Jenis Anggota</label><br>
    <select name="jenis_anggota" required>
        <option value="Mahasiswa"
            <?= $data['jenis_anggota'] == "Mahasiswa" ? "selected" : ""; ?>>
            Mahasiswa
        </option>

        <option value="Dosen"
            <?= $data['jenis_anggota'] == "Dosen" ? "selected" : ""; ?>>
            Dosen
        </option>

        <option value="Tenaga Kependidikan"
            <?= $data['jenis_anggota'] == "Tenaga Kependidikan" ? "selected" : ""; ?>>
            Tenaga Kependidikan
        </option>
    </select>
    <br><br>

    <label>Alamat</label><br>
    <textarea name="alamat" required><?= htmlspecialchars($data['alamat']); ?></textarea>
    <br><br>

    <button type="submit">Simpan Perubahan</button>

</form>

</body>
</html>